/**
 * Shared client-side Rent Date Validation helper for Add, Edit, and Renew pages.
 */
(function (window) {
    'use strict';

    function parseYmd(dateStr) {
        if (!dateStr || typeof dateStr !== 'string') {
            return null;
        }
        var trimmed = $.trim(dateStr);
        var match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(trimmed);
        if (!match) {
            return null;
        }
        var y = parseInt(match[1], 10);
        var m = parseInt(match[2], 10) - 1;
        var d = parseInt(match[3], 10);
        var dt = new Date(y, m, d);
        if (dt.getFullYear() !== y || dt.getMonth() !== m || dt.getDate() !== d) {
            return null;
        }
        dt.setHours(0, 0, 0, 0);
        return dt;
    }

    function formatYmd(date) {
        var yyyy = date.getFullYear();
        var mm = ('0' + (date.getMonth() + 1)).slice(-2);
        var dd = ('0' + date.getDate()).slice(-2);
        return yyyy + '-' + mm + '-' + dd;
    }

    function getTodayYmd() {
        var now = new Date();
        now.setHours(0, 0, 0, 0);
        return formatYmd(now);
    }

    function addMonthsClamped(date, months) {
        var y = date.getFullYear();
        var m = date.getMonth() + months;
        var d = date.getDate();
        var target = new Date(y, m, 1);
        var lastDay = new Date(target.getFullYear(), target.getMonth() + 1, 0).getDate();
        target.setDate(Math.min(d, lastDay));
        target.setHours(0, 0, 0, 0);
        return target;
    }

    function getExpectedPaymentDate(rentStartDt, payMode) {
        var start = parseYmd(rentStartDt);
        if (!start) {
            return null;
        }
        var mode = $.trim(payMode || '');
        var expected = new Date(start.getTime());
        switch (mode) {
            case 'Hour':
            case 'Day':
                expected.setDate(expected.getDate() + 1);
                break;
            case 'Week':
                expected.setDate(expected.getDate() + 7);
                break;
            case 'Month':
                expected = addMonthsClamped(start, 1);
                break;
            case 'Quarterly':
                expected = addMonthsClamped(start, 3);
                break;
            case 'Half Yearly':
                expected = addMonthsClamped(start, 6);
                break;
            case 'Annually':
                expected = addMonthsClamped(start, 12);
                break;
            default:
                return null;
        }
        return formatYmd(expected);
    }

    function validate(opts) {
        var rentStartStr = $.trim(opts.rentStartDt || '');
        var rentEndStr = $.trim(opts.rentEndDt || '');
        var pymntStr = $.trim(opts.pymntDt || '');
        var payMode = $.trim(opts.payMode || '');
        var todayStr = opts.today || getTodayYmd();

        if (rentStartStr === '') {
            return { field: 'rent_start_dt', message: '! Select Rent Start Date.' };
        }
        var start = parseYmd(rentStartStr);
        if (!start) {
            return { field: 'rent_start_dt', message: '! Invalid Rent Start Date format (YYYY-MM-DD).' };
        }

        if (rentEndStr === '') {
            return { field: 'rent_end_dt', message: '! Select Rent End Date.' };
        }
        var end = parseYmd(rentEndStr);
        if (!end) {
            return { field: 'rent_end_dt', message: '! Invalid Rent End Date format (YYYY-MM-DD).' };
        }

        var today = parseYmd(todayStr);
        if (end < today) {
            return { field: 'rent_end_dt', message: '! Rent End Date cannot be in the past.' };
        }

        if (start >= end) {
            return { field: 'rent_end_dt', message: '! Rent End Date must be after Rent Start Date.' };
        }

        if (pymntStr === '') {
            return { field: 'pymnt_dt', message: '! Select Payment Start From Date.' };
        }
        var payment = parseYmd(pymntStr);
        if (!payment) {
            return { field: 'pymnt_dt', message: '! Invalid Payment Start From Date format (YYYY-MM-DD).' };
        }

        if (payment < start) {
            return { field: 'pymnt_dt', message: '! Payment Start From Date cannot be before Rent Start Date.' };
        }

        if (payment > end) {
            return { field: 'pymnt_dt', message: '! Payment Start From Date must be within Rent Start Date and Rent End Date.' };
        }

        if (payMode !== '') {
            var expectedStr = getExpectedPaymentDate(rentStartStr, payMode);
            if (expectedStr !== null) {
                var expected = parseYmd(expectedStr);
                if (expected > end) {
                    return {
                        field: 'rent_end_dt',
                        message: '! For ' + payMode + ' payment mode, Payment Start From Date (' + expectedStr + ') exceeds Rent End Date. Please extend Rent End Date.'
                    };
                }
                if (pymntStr !== expectedStr) {
                    return {
                        field: 'pymnt_dt',
                        message: '! For ' + payMode + ' payment mode, Payment Start From Date should be ' + expectedStr + '.'
                    };
                }
            }
        }

        return null;
    }

    window.RentDateValidator = {
        parseYmd: parseYmd,
        formatYmd: formatYmd,
        getTodayYmd: getTodayYmd,
        addMonthsClamped: addMonthsClamped,
        getExpectedPaymentDate: getExpectedPaymentDate,
        validate: validate
    };
})(window);
