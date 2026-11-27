// 12-11-2026 start by sailesh
/**
 * Shared client-side filtering, searching, sorting, and month-year helpers
 * for Individual Operator Rate listing pages.
 */
(function (window) {
    'use strict';

    function escapeSqlValue(val) {
        return String(val)
            .replace(/\\/g, '\\\\')
            .replace(/'/g, "\\'");
    }

    function sqlMonthYearYmExpr(col) {
        return "(CASE " +
            "WHEN " + col + " IS NULL OR TRIM(CAST(" + col + " AS CHAR)) IN ('', '00-00', '00/00', '0000-00', '0000-00-00') THEN '' " +
            "WHEN TRIM(CAST(" + col + " AS CHAR)) REGEXP '^(0[1-9]|1[0-2])-[0-9]{4}$' THEN CONCAT(RIGHT(TRIM(CAST(" + col + " AS CHAR)), 4), '-', LEFT(TRIM(CAST(" + col + " AS CHAR)), 2)) " +
            "WHEN TRIM(CAST(" + col + " AS CHAR)) REGEXP '^(0[1-9]|1[0-2])/[0-9]{4}$' THEN CONCAT(RIGHT(TRIM(CAST(" + col + " AS CHAR)), 4), '-', LEFT(TRIM(CAST(" + col + " AS CHAR)), 2)) " +
            "WHEN TRIM(CAST(" + col + " AS CHAR)) REGEXP '^[0-9]{4}-(0[1-9]|1[0-2])' THEN LEFT(TRIM(CAST(" + col + " AS CHAR)), 7) " +
            "ELSE '' END)";
    }

    function parseFilterMonthOrDate(raw) {
        var s = $.trim(String(raw || ''));
        if (!s || typeof moment === 'undefined') {
            return { ym: '', ymd: '' };
        }
        var monthFormats = ['MM-YYYY', 'MM/YYYY', 'M-YYYY', 'M/YYYY', 'YYYY-MM', 'YYYY/MM'];
        for (var i = 0; i < monthFormats.length; i++) {
            var m = moment(s, monthFormats[i], true);
            if (m.isValid()) {
                return { ym: m.format('YYYY-MM'), ymd: '' };
            }
        }
        var dayFormats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
        for (var j = 0; j < dayFormats.length; j++) {
            var d = moment(s, dayFormats[j], true);
            if (d.isValid()) {
                return { ym: d.format('YYYY-MM'), ymd: d.format('YYYY-MM-DD') };
            }
        }
        return { ym: '', ymd: '' };
    }

    function buildOperatorRateDateRangeSql(fromRaw, toRaw) {
        var fromParsed = parseFilterMonthOrDate(fromRaw);
        var toParsed = parseFilterMonthOrDate(toRaw);
        var fromYm = escapeSqlValue(fromParsed.ym);
        var toYm = escapeSqlValue(toParsed.ym);
        var fromExpr = sqlMonthYearYmExpr('a.`fromdate`');
        var toExpr = sqlMonthYearYmExpr('a.`todate`');

        if (fromYm && toYm) {
            return " AND (DATE_FORMAT(a.created_on, '%Y-%m') BETWEEN '" + fromYm + "' AND '" + toYm + "' " +
                "OR (" + fromExpr + " != '' AND " + fromExpr + " BETWEEN '" + fromYm + "' AND '" + toYm + "') " +
                "OR (" + toExpr + " != '' AND " + toExpr + " BETWEEN '" + fromYm + "' AND '" + toYm + "')) ";
        }
        if (fromYm) {
            return " AND (DATE_FORMAT(a.created_on, '%Y-%m') >= '" + fromYm + "' " +
                "OR (" + fromExpr + " != '' AND " + fromExpr + " >= '" + fromYm + "')) ";
        }
        if (toYm) {
            return " AND (DATE_FORMAT(a.created_on, '%Y-%m') <= '" + toYm + "' " +
                "OR (" + toExpr + " != '' AND " + toExpr + " <= '" + toYm + "')) ";
        }
        return '';
    }

    function buildOperatorRateSearchSql(searchRaw) {
        var s = $.trim(String(searchRaw || ''));
        if (!s) {
            return '';
        }
        var parsed = parseFilterMonthOrDate(s);
        var fromExpr = sqlMonthYearYmExpr('a.`fromdate`');
        var toExpr = sqlMonthYearYmExpr('a.`todate`');

        if (parsed.ymd) {
            var ymd = escapeSqlValue(parsed.ymd);
            var ym = escapeSqlValue(parsed.ym);
            return " AND (DATE(a.created_on) = '" + ymd + "' OR " + fromExpr + " = '" + ym + "' OR " + toExpr + " = '" + ym + "') ";
        }
        if (parsed.ym) {
            var ymOnly = escapeSqlValue(parsed.ym);
            return " AND (DATE_FORMAT(a.created_on, '%Y-%m') = '" + ymOnly + "' OR " + fromExpr + " = '" + ymOnly + "' OR " + toExpr + " = '" + ymOnly + "') ";
        }

        var escaped = escapeSqlValue(s);
        return " AND ( b.`organisation` LIKE '%" + escaped + "%' " +
            "OR i.fullname LIKE '%" + escaped + "%' " +
            "OR DATE_FORMAT(a.created_on, '%d-%m-%Y') LIKE '%" + escaped + "%' " +
            "OR DATE_FORMAT(a.created_on, '%m-%Y') LIKE '%" + escaped + "%' " +
            "OR CAST(a.`fromdate` AS CHAR) LIKE '%" + escaped + "%' " +
            "OR CAST(a.`todate` AS CHAR) LIKE '%" + escaped + "%' " +
            "OR a.optrrate LIKE '%" + escaped + "%' " +
            "OR c.pname LIKE '%" + escaped + "%' " +
            "OR d.spname LIKE '%" + escaped + "%' " +
            "OR e.distname LIKE '%" + escaped + "%' " +
            "OR f.blockname LIKE '%" + escaped + "%' " +
            "OR j.gpname LIKE '%" + escaped + "%' " +
            "OR g.operatorname LIKE '%" + escaped + "%' " +
            "OR h.sname LIKE '%" + escaped + "%') ";
    }

    window.sqlMonthYearYmExpr = sqlMonthYearYmExpr;
    window.buildOperatorRateDateRangeSql = buildOperatorRateDateRangeSql;
    window.buildOperatorRateSearchSql = buildOperatorRateSearchSql;
})(window);
// 12-11-2026 end by sailesh
