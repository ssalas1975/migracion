"use strict";

var _interopRequireDefault = require("@babel/runtime/helpers/interopRequireDefault");
Object.defineProperty(exports, "__esModule", {
  value: true
});
exports.default = exports.Participant = void 0;
var _createClass2 = _interopRequireDefault(require("@babel/runtime/helpers/createClass"));
var _classCallCheck2 = _interopRequireDefault(require("@babel/runtime/helpers/classCallCheck"));
var Participant = exports.Participant = exports.default = /*#__PURE__*/(0, _createClass2.default)(function Participant(id, name) {
  (0, _classCallCheck2.default)(this, Participant);
  this.id = id;
  this.name = name;
});