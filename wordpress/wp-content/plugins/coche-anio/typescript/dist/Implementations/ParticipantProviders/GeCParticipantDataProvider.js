"use strict";

var _interopRequireDefault = require("@babel/runtime/helpers/interopRequireDefault");
Object.defineProperty(exports, "__esModule", {
  value: true
});
exports.default = exports.GeCParticipantDataProvider = void 0;
var _regenerator = _interopRequireDefault(require("@babel/runtime/regenerator"));
var _asyncToGenerator2 = _interopRequireDefault(require("@babel/runtime/helpers/asyncToGenerator"));
var _classCallCheck2 = _interopRequireDefault(require("@babel/runtime/helpers/classCallCheck"));
var _createClass2 = _interopRequireDefault(require("@babel/runtime/helpers/createClass"));
var _defineProperty2 = _interopRequireDefault(require("@babel/runtime/helpers/defineProperty"));
var _GigyaCookieParticipantDataProvider = _interopRequireDefault(require("./GigyaCookieParticipantDataProvider"));
var _GigyaParticipant = _interopRequireDefault(require("./GeC/Gigya/GigyaParticipant"));
var GeCParticipantDataProvider = exports.GeCParticipantDataProvider = exports.default = /*#__PURE__*/function () {
  /**
   *
   * @param gigyaUserData
   */
  function GeCParticipantDataProvider(gigyaUserData) {
    (0, _classCallCheck2.default)(this, GeCParticipantDataProvider);
    (0, _defineProperty2.default)(this, "gigyaProvider", new _GigyaCookieParticipantDataProvider.default());
    (0, _defineProperty2.default)(this, "endpoint", "/wp-json/vocce/v1/login");
    this.participant = new _GigyaParticipant.default(gigyaUserData);
  }

  /**
   * Gets current participant if available
   * @returns
   */
  return (0, _createClass2.default)(GeCParticipantDataProvider, [{
    key: "getCurrentParticipant",
    value: (function () {
      var _getCurrentParticipant = (0, _asyncToGenerator2.default)(/*#__PURE__*/_regenerator.default.mark(function _callee() {
        var participant;
        return _regenerator.default.wrap(function (_context) {
          while (1) switch (_context.prev = _context.next) {
            case 0:
              if (!(this.participant.extra.gecData && this.participant.extra.gecData.token)) {
                _context.next = 1;
                break;
              }
              return _context.abrupt("return", this.participant);
            case 1:
              _context.next = 2;
              return this.gigyaProvider.getCurrentParticipant();
            case 2:
              participant = _context.sent;
              if (!participant) {
                _context.next = 4;
                break;
              }
              _context.next = 3;
              return this.login();
            case 3:
              if (!_context.sent) {
                _context.next = 4;
                break;
              }
              return _context.abrupt("return", this.participant);
            case 4:
              return _context.abrupt("return", null);
            case 5:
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
     * Makes a remote login against API
     */
    )
  }, {
    key: "login",
    value: (function () {
      var _login = (0, _asyncToGenerator2.default)(/*#__PURE__*/_regenerator.default.mark(function _callee2() {
        var response, data, loginResponse;
        return _regenerator.default.wrap(function (_context2) {
          while (1) switch (_context2.prev = _context2.next) {
            case 0:
              _context2.next = 1;
              return fetch(this.getEndpointPath() + this.endpoint, {
                method: "POST",
                body: JSON.stringify({
                  uid: this.participant.id,
                  email: this.participant.extra.gigyaData.email,
                  nickname: this.participant.extra.gigyaData.nickname
                }),
                headers: {
                  "Content-type": "application/json; charset=UTF-8"
                }
              });
            case 1:
              response = _context2.sent;
              if (!response.ok) {
                _context2.next = 3;
                break;
              }
              _context2.next = 2;
              return response.json();
            case 2:
              data = _context2.sent;
              loginResponse = data;
              if (!loginResponse) {
                _context2.next = 3;
                break;
              }
              this.participant.extra.gecData = loginResponse;
              return _context2.abrupt("return", true);
            case 3:
              return _context2.abrupt("return", false);
            case 4:
            case "end":
              return _context2.stop();
          }
        }, _callee2, this);
      }));
      function login() {
        return _login.apply(this, arguments);
      }
      return login;
    }()
    /**
     * Gets the root path from the current URL
     * @returns
     */
    )
  }, {
    key: "getEndpointPath",
    value: function getEndpointPath() {
      return "/" + document.location.pathname.split("/").find(function (part) {
        return part != "";
      })
      // document.location.origin
;
    }
  }]);
}();