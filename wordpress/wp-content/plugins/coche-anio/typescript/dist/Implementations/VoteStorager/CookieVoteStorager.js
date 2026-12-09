"use strict";

var _interopRequireDefault = require("@babel/runtime/helpers/interopRequireDefault");
Object.defineProperty(exports, "__esModule", {
  value: true
});
exports.default = exports.CookieVoteStorager = void 0;
var _regenerator = _interopRequireDefault(require("@babel/runtime/regenerator"));
var _asyncToGenerator2 = _interopRequireDefault(require("@babel/runtime/helpers/asyncToGenerator"));
var _classCallCheck2 = _interopRequireDefault(require("@babel/runtime/helpers/classCallCheck"));
var _createClass2 = _interopRequireDefault(require("@babel/runtime/helpers/createClass"));
var _defineProperty2 = _interopRequireDefault(require("@babel/runtime/helpers/defineProperty"));
var CookieVoteStorager = exports.CookieVoteStorager = exports.default = /*#__PURE__*/function () {
  function CookieVoteStorager(userId) {
    (0, _classCallCheck2.default)(this, CookieVoteStorager);
    (0, _defineProperty2.default)(this, "cookieName", "vocsc_vt_");
    this.cookieName = this.cookieName + userId;
    this.userId = this.cookieName + userId;
  }
  return (0, _createClass2.default)(CookieVoteStorager, [{
    key: "get",
    value: function get() {
      return this.readCookie();
    }
  }, {
    key: "set",
    value: function () {
      var _set = (0, _asyncToGenerator2.default)(/*#__PURE__*/_regenerator.default.mark(function _callee(contestId, candidateId) {
        var cookieData;
        return _regenerator.default.wrap(function (_context) {
          while (1) switch (_context.prev = _context.next) {
            case 0:
              _context.next = 1;
              return this.readCookie();
            case 1:
              cookieData = _context.sent;
              cookieData.votes.push({
                contestId: contestId,
                candidateId: candidateId
              });
              document.cookie = this.cookieName + "=" + JSON.stringify(cookieData) + ";path=/";
            case 2:
            case "end":
              return _context.stop();
          }
        }, _callee, this);
      }));
      function set(_x, _x2) {
        return _set.apply(this, arguments);
      }
      return set;
    }()
    /**
     * Gets vocsc_vt cookie
     * @returns
     */
  }, {
    key: "readCookie",
    value: (function () {
      var _readCookie = (0, _asyncToGenerator2.default)(/*#__PURE__*/_regenerator.default.mark(function _callee2() {
        var _this = this;
        var voteCookie;
        return _regenerator.default.wrap(function (_context2) {
          while (1) switch (_context2.prev = _context2.next) {
            case 0:
              voteCookie = document.cookie.split(";").find(function (cookie) {
                return cookie.includes(_this.cookieName + "=");
              });
              if (voteCookie) {
                _context2.next = 1;
                break;
              }
              return _context2.abrupt("return", {
                votes: []
              });
            case 1:
              return _context2.abrupt("return", JSON.parse(voteCookie.replace(this.cookieName + "=", "")));
            case 2:
            case "end":
              return _context2.stop();
          }
        }, _callee2, this);
      }));
      function readCookie() {
        return _readCookie.apply(this, arguments);
      }
      return readCookie;
    }())
  }]);
}();