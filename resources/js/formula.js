const FUNCTIONS = ['SUM', 'AVERAGE', 'AVG', 'MIN', 'MAX', 'ROUND', 'ABS', 'SQRT', 'COUNT'];

export function columnLetter(index) {
    let letter = '';

    for (let i = index + 1; i > 0; i = Math.floor((i - 1) / 26)) {
        letter = String.fromCharCode(65 + ((i - 1) % 26)) + letter;
    }

    return letter;
}

export function columnIndex(letters) {
    let index = 0;

    for (const char of letters.toUpperCase()) {
        index = index * 26 + (char.charCodeAt(0) - 64);
    }

    return index - 1;
}

function tokenize(expression) {
    const pattern = /\s*([A-Za-z]{1,3}[1-9][0-9]*|[A-Za-z]+|[0-9]*\.?[0-9]+|\+|-|\*|\/|\^|%|\(|\)|,|;|:)/g;
    const tokens = [];
    let match;

    while ((match = pattern.exec(expression)) !== null) {
        const value = match[1];

        if (value === '') {
            continue;
        }

        if (/^[0-9]*\.?[0-9]+$/.test(value)) {
            tokens.push(['number', parseFloat(value)]);
        } else if (/^[A-Za-z]{1,3}[1-9][0-9]*$/.test(value)) {
            tokens.push(['ref', value.toUpperCase()]);
        } else if (/^[A-Za-z]+$/.test(value)) {
            tokens.push(['name', value.toUpperCase()]);
        } else {
            tokens.push(['symbol', value]);
        }
    }

    tokens.push(['eof', '']);

    return tokens;
}

class FormulaError extends Error {}

class Parser {
    constructor(tokens, engine) {
        this.tokens = tokens;
        this.engine = engine;
        this.position = 0;
    }

    parse() {
        const value = this.expression();

        if (this.peek()[0] !== 'eof') {
            throw new FormulaError('syntax');
        }

        return value;
    }

    expression() {
        let value = this.term();

        while (this.peek()[0] === 'symbol' && ['+', '-'].includes(this.peek()[1])) {
            const operator = this.next()[1];
            const right = this.term();
            value = operator === '+' ? value + right : value - right;
        }

        return value;
    }

    term() {
        let value = this.factor();

        while (this.peek()[0] === 'symbol' && ['*', '/'].includes(this.peek()[1])) {
            const operator = this.next()[1];
            const right = this.factor();

            if (operator === '/' && right === 0) {
                throw new FormulaError('div0');
            }

            value = operator === '*' ? value * right : value / right;
        }

        return value;
    }

    factor() {
        let value = this.unary();

        if (this.peek()[0] === 'symbol' && this.peek()[1] === '^') {
            this.next();
            value = value ** this.factor();
        }

        return value;
    }

    unary() {
        const token = this.peek();

        if (token[0] === 'symbol' && ['+', '-'].includes(token[1])) {
            this.next();

            return token[1] === '-' ? -this.unary() : this.unary();
        }

        return this.postfix();
    }

    postfix() {
        let value = this.primary();

        while (this.peek()[0] === 'symbol' && this.peek()[1] === '%') {
            this.next();
            value /= 100;
        }

        return value;
    }

    primary() {
        const token = this.next();

        if (token[0] === 'number') {
            return token[1];
        }

        if (token[0] === 'ref') {
            return this.engine.valueOf(token[1]);
        }

        if (token[0] === 'name') {
            return this.functionCall(token[1]);
        }

        if (token[0] === 'symbol' && token[1] === '(') {
            const value = this.expression();
            this.expect(')');

            return value;
        }

        throw new FormulaError('syntax');
    }

    functionCall(name) {
        this.expect('(');

        const args = [];

        if (!(this.peek()[0] === 'symbol' && this.peek()[1] === ')')) {
            do {
                args.push(this.argument());
            } while (this.peek()[0] === 'symbol' && [',', ';'].includes(this.peek()[1]) && this.next());
        }

        this.expect(')');

        return this.applyFunction(name, args);
    }

    argument() {
        const token = this.peek();
        const next = this.tokens[this.position + 1];

        if (token[0] === 'ref' && next && next[0] === 'symbol' && next[1] === ':') {
            const from = this.next()[1];
            this.next();
            const to = this.next();

            if (to[0] !== 'ref') {
                throw new FormulaError('syntax');
            }

            return this.engine.rangeValues(from, to[1]);
        }

        return this.expression();
    }

    applyFunction(name, args) {
        if (!FUNCTIONS.includes(name)) {
            throw new FormulaError('unknown_function');
        }

        const numbers = args.flat();
        const single = numbers.length ? Number(numbers[0]) : 0;

        switch (name) {
            case 'SUM':
                return numbers.reduce((sum, value) => sum + Number(value), 0);
            case 'AVERAGE':
            case 'AVG':
                if (!numbers.length) {
                    throw new FormulaError('div0');
                }

                return numbers.reduce((sum, value) => sum + Number(value), 0) / numbers.length;
            case 'MIN':
                return numbers.length ? Math.min(...numbers.map(Number)) : 0;
            case 'MAX':
                return numbers.length ? Math.max(...numbers.map(Number)) : 0;
            case 'COUNT':
                return numbers.length;
            case 'ABS':
                return Math.abs(single);
            case 'SQRT':
                return Math.sqrt(Math.max(0, single));
            case 'ROUND':
                return Math.round(single * 10 ** Number(numbers[1] ?? 0)) / 10 ** Number(numbers[1] ?? 0);
            default:
                throw new FormulaError('unknown_function');
        }
    }

    expect(symbol) {
        const token = this.next();

        if (token[0] !== 'symbol' || token[1] !== symbol) {
            throw new FormulaError('syntax');
        }
    }

    peek() {
        return this.tokens[this.position] ?? ['eof', ''];
    }

    next() {
        const token = this.tokens[this.position] ?? ['eof', ''];
        this.position += 1;

        return token;
    }
}

class Engine {
    constructor(grid) {
        this.raw = {};
        this.values = {};
        this.errors = {};
        this.visiting = {};

        grid.forEach((row, rowIndex) => {
            row.forEach((raw, columnIndex) => {
                if (raw === null || raw === undefined || raw === '') {
                    return;
                }

                this.raw[columnLetter(columnIndex) + (rowIndex + 1)] = String(raw);
            });
        });
    }

    evaluate() {
        Object.keys(this.raw).forEach((reference) => this.resolve(reference));

        return { values: this.values, errors: this.errors };
    }

    resolve(reference) {
        if (Object.prototype.hasOwnProperty.call(this.values, reference)) {
            return this.values[reference];
        }

        if (this.visiting[reference]) {
            throw new FormulaError('circular');
        }

        const raw = this.raw[reference];

        if (raw === undefined || raw === '') {
            this.values[reference] = 0;

            return 0;
        }

        if (!raw.startsWith('=')) {
            const numeric = parseFloat(raw);

            this.values[reference] = Number.isFinite(numeric) ? numeric : 0;

            return this.values[reference];
        }

        this.visiting[reference] = true;

        try {
            const parser = new Parser(tokenize(raw.slice(1)), this);
            const value = parser.parse();

            if (!Number.isFinite(value)) {
                throw new FormulaError('div0');
            }

            this.values[reference] = value;
        } catch (error) {
            this.values[reference] = null;
            this.errors[reference] = error instanceof FormulaError ? error.message : 'invalid';
        } finally {
            delete this.visiting[reference];
        }

        return this.values[reference];
    }

    valueOf(reference) {
        if (this.errors[reference]) {
            throw new FormulaError('ref');
        }

        const value = this.resolve(reference);

        if (value === null) {
            throw new FormulaError('ref');
        }

        return value;
    }

    rangeValues(from, to) {
        const start = parseReference(from);
        const end = parseReference(to);

        if (!start || !end) {
            throw new FormulaError('syntax');
        }

        const values = [];

        for (let row = Math.min(start[1], end[1]); row <= Math.max(start[1], end[1]); row += 1) {
            for (let column = Math.min(start[0], end[0]); column <= Math.max(start[0], end[0]); column += 1) {
                values.push(this.valueOf(columnLetter(column) + (row + 1)));
            }
        }

        return values;
    }
}

function parseReference(reference) {
    const match = /^([A-Za-z]+)([1-9][0-9]*)$/.exec(reference);

    if (!match) {
        return null;
    }

    return [columnIndex(match[1]), parseInt(match[2], 10) - 1];
}

export function evaluateGrid(grid) {
    return new Engine(grid).evaluate();
}
