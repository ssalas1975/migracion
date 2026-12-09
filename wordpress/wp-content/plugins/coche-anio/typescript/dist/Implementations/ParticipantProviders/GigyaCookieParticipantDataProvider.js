"use strict";

var _interopRequireDefault = require("@babel/runtime/helpers/interopRequireDefault");
Object.defineProperty(exports, "__esModule", {
  value: true
});
exports.default = exports.GigyaCookieParticipantDataProvider = void 0;
var _regenerator = _interopRequireDefault(require("@babel/runtime/regenerator"));
var _asyncToGenerator2 = _interopRequireDefault(require("@babel/runtime/helpers/asyncToGenerator"));
var _classCallCheck2 = _interopRequireDefault(require("@babel/runtime/helpers/classCallCheck"));
var _createClass2 = _interopRequireDefault(require("@babel/runtime/helpers/createClass"));
var _defineProperty2 = _interopRequireDefault(require("@babel/runtime/helpers/defineProperty"));
var _Participant = _interopRequireDefault(require("../../Core/Participant/interfaces/Participant"));
var GigyaCookieParticipantDataProvider = exports.GigyaCookieParticipantDataProvider = exports.default = /*#__PURE__*/function () {
  function GigyaCookieParticipantDataProvider() {
    (0, _classCallCheck2.default)(this, GigyaCookieParticipantDataProvider);
    (0, _defineProperty2.default)(this, "gigyaCookieName", "voc_uid");
  }
  return (0, _createClass2.default)(GigyaCookieParticipantDataProvider, [{
    key: "getCurrentParticipant",
    value: (
    /**
     * Gets current participant if available
     * @returns
     */
    function () {
      var _getCurrentParticipant = (0, _asyncToGenerator2.default)(/*#__PURE__*/_regenerator.default.mark(function _callee() {
        var gigyaCookie;
        return _regenerator.default.wrap(function (_context) {
          while (1) switch (_context.prev = _context.next) {
            case 0:
              _context.next = 1;
              return this.getGigyaCookie();
            case 1:
              gigyaCookie = _context.sent;
              if (!gigyaCookie) {
                _context.next = 2;
                break;
              }
              return _context.abrupt("return", new _Participant.default(gigyaCookie.uid, gigyaCookie.firstName + " " + gigyaCookie.lastName));
            case 2:
              return _context.abrupt("return", null);
            case 3:
            case "end":
              return _context.stop();
          }
        }, _callee, this);
      }));
      function getCurrentParticipant() {
        return _getCurrentParticipant.apply(this, arguments);
      }
      return getCurrentParticipant;
    }()
    /**
     * Gets gigya Cookie data
     * @returns
     */
    )
  }, {
    key: "getGigyaCookie",
    value: (function () {
      var _getGigyaCookie = (0, _asyncToGenerator2.default)(/*#__PURE__*/_regenerator.default.mark(function _callee2() {
        var _this = this;
        var gigyaCookie;
        return _regenerator.default.wrap(function (_context2) {
          while (1) switch (_context2.prev = _context2.next) {
            case 0:
              gigyaCookie = document.cookie.split(";").find(function (cookie) {
                return cookie.includes(_this.gigyaCookieName + "=");
              });
              if (gigyaCookie) {
                _context2.next = 1;
                break;
              }
              return _context2.abrupt("return", null);
            case 1:
              return _context2.abrupt("return", JSON.parse(decodeURIComponent(gigyaCookie.replace(this.gigyaCookieName + "=", ""))));
            case 2:
            case "end":
              return _context2.stop();
          }
        }, _callee2, this);
      }));
      function getGigyaCookie() {
        return _getGigyaCookie.apply(this, arguments);
      }
      return getGigyaCookie;
    }())
  }]);
}();