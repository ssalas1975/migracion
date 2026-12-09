"use strict";

var _interopRequireDefault = require("@babel/runtime/helpers/interopRequireDefault");
Object.defineProperty(exports, "__esModule", {
  value: true
});
exports.default = exports.VoteResult = void 0;
var _createClass2 = _interopRequireDefault(require("@babel/runtime/helpers/createClass"));
var _classCallCheck2 = _interopRequireDefault(require("@babel/runtime/helpers/classCallCheck"));
/**
 * This class will wrap a responses for vote
 */
var VoteResult = exports.VoteResult = exports.default = /*#__PURE__*/(0, _createClass2.default)(function VoteResult(result) {
  var message = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : "";
  (0, _classCallCheck2.default)(this, VoteResult);
  this.result = result;
  this.message = message;
});