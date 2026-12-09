"use strict";

var _interopRequireDefault = require("@babel/runtime/helpers/interopRequireDefault");
Object.defineProperty(exports, "__esModule", {
  value: true
});
exports.default = exports.EmptyParticipantDataProvider = void 0;
var _regenerator = _interopRequireDefault(require("@babel/runtime/regenerator"));
var _asyncToGenerator2 = _interopRequireDefault(require("@babel/runtime/helpers/asyncToGenerator"));
var _classCallCheck2 = _interopRequireDefault(require("@babel/runtime/helpers/classCallCheck"));
var _createClass2 = _interopRequireDefault(require("@babel/runtime/helpers/createClass"));
var EmptyParticipantDataProvider = exports.EmptyParticipantDataProvider = exports.default = /*#__PURE__*/function () {
  function EmptyParticipantDataProvider() {
    (0, _classCallCheck2.default)(this, EmptyParticipantDataProvider);
  }
  return (0, _createClass2.default)(EmptyParticipantDataProvider, [{
    key: "getCurrentParticipant",
    value: (
    /**
     * Gets current participant if available
     * @returns
     */
    function () {
      var _getCurrentParticipant = (0, _asyncToGenerator2.default)(/*#__PURE__*/_regenerator.default.mark(function _callee() {
        return _regenerator.default.wrap(function (_context) {
          while (1) switch (_context.prev = _context.next) {
            case 0:
              return _context.abrupt("return", null);
            case 1:
            case "end":
              return _context.stop();
          }
        }, _callee);
      }));
      function getCurrentParticipant() {
        return _getCurrentParticipant.apply(this, arguments);
      }
      return getCurrentParticipant;
    }())
  }]);
}();