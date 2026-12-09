"use strict";

var _interopRequireDefault = require("@babel/runtime/helpers/interopRequireDefault");
Object.defineProperty(exports, "__esModule", {
  value: true
});
exports.default = exports.GigyaParticipant = void 0;
var _createClass2 = _interopRequireDefault(require("@babel/runtime/helpers/createClass"));
var _classCallCheck2 = _interopRequireDefault(require("@babel/runtime/helpers/classCallCheck"));
var _possibleConstructorReturn2 = _interopRequireDefault(require("@babel/runtime/helpers/possibleConstructorReturn"));
var _getPrototypeOf2 = _interopRequireDefault(require("@babel/runtime/helpers/getPrototypeOf"));
var _inherits2 = _interopRequireDefault(require("@babel/runtime/helpers/inherits"));
var _Participant2 = _interopRequireDefault(require("../../../../Core/Participant/interfaces/Participant"));
var _GigyaUserExtraData = _interopRequireDefault(require("./GigyaUserData/GigyaUserExtraData"));
function _callSuper(t, o, e) { return o = (0, _getPrototypeOf2.default)(o), (0, _possibleConstructorReturn2.default)(t, _isNativeReflectConstruct() ? Reflect.construct(o, e || [], (0, _getPrototypeOf2.default)(t).constructor) : o.apply(t, e)); }
function _isNativeReflectConstruct() { try { var t = !Boolean.prototype.valueOf.call(Reflect.construct(Boolean, [], function () {})); } catch (t) {} return (_isNativeReflectConstruct = function _isNativeReflectConstruct() { return !!t; })(); }
var GigyaParticipant = exports.GigyaParticipant = exports.default = /*#__PURE__*/function (_Participant) {
  function GigyaParticipant(gigyaUserData) {
    var _this;
    (0, _classCallCheck2.default)(this, GigyaParticipant);
    _this = _callSuper(this, GigyaParticipant, [gigyaUserData.UID, gigyaUserData.nickname]);
    _this.extra = new _GigyaUserExtraData.default();
    _this.extra.gigyaData = gigyaUserData;
    return _this;
  }
  (0, _inherits2.default)(GigyaParticipant, _Participant);
  return (0, _createClass2.default)(GigyaParticipant);
}(_Participant2.default);