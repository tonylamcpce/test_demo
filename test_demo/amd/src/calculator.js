// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.

define(['core/str'], function(Str) {
    var isValidExpression = function(expression) {
        return /^[0-9+\-*/().\s]+$/.test(expression);
    };

    var calculate = function(root) {
        var input = root.querySelector('#calculator-expression');
        var result = root.querySelector('[data-region="result"]');
        var expression = input.value.trim();

        if (!expression || !isValidExpression(expression)) {
            Str.get_string('errorinvalidexpression', 'calculator').done(function(message) {
                result.textContent = message;
            });
            return;
        }

        try {
            /* eslint-disable no-new-func */
            var value = Function('"use strict"; return (' + expression + ');')();
            /* eslint-enable no-new-func */

            if (typeof value !== 'number' || !Number.isFinite(value)) {
                throw new Error('Invalid result');
            }

            Str.get_string('result', 'calculator', value).done(function(message) {
                result.textContent = message;
            });
        } catch (error) {
            Str.get_string('errorinvalidexpression', 'calculator').done(function(message) {
                result.textContent = message;
            });
        }
    };

    return {
        init: function() {
            var root = document.querySelector('[data-region="calculator"]');

            if (!root) {
                return;
            }

            root.querySelector('[data-action="calculate"]').addEventListener('click', function() {
                calculate(root);
            });

            root.querySelector('#calculator-expression').addEventListener('keydown', function(event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    calculate(root);
                }
            });
        }
    };
});
