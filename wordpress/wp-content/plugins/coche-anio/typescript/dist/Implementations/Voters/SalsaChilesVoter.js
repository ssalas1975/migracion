"use strict";

var _interopRequireDefault = require("@babel/runtime/helpers/interopRequireDefault");
Object.defineProperty(exports, "__esModule", {
  value: true
});
exports.default = exports.SalsaChilesVoter = void 0;
var _regenerator = _interopRequireDefault(require("@babel/runtime/regenerator"));
var _asyncToGenerator2 = _interopRequireDefault(require("@babel/runtime/helpers/asyncToGenerator"));
var _classCallCheck2 = _interopRequireDefault(require("@babel/runtime/helpers/classCallCheck"));
var _createClass2 = _interopRequireDefault(require("@babel/runtime/helpers/createClass"));
var _defineProperty2 = _interopRequireDefault(require("@babel/runtime/helpers/defineProperty"));
var _VoteResult = _interopRequireDefault(require("../VoteResult"));
var SalsaChilesVoter = exports.SalsaChilesVoter = exports.default = /*#__PURE__*/function () {
  function SalsaChilesVoter(participantDataProvider, voteChecker, storager) {
    (0, _classCallCheck2.default)(this, SalsaChilesVoter);
    (0, _defineProperty2.default)(this, "endpoint", "/wp-json/vocce/v1/vote");
    this.participantDataProvider = participantDataProvider;
    this.voteChecker = voteChecker;
    this.storager = storager;
  }

  /**
   * Votes for a candidate
   * @param contestIdentifier
   * @param candidateIdentifier
   */
  return (0, _createClass2.default)(SalsaChilesVoter, [{
    key: "vote",
    value: (function () {
      var _vote = (0, _asyncToGenerator2.default)(/*#__PURE__*/_regenerator.default.mark(function _callee(contestIdentifier, candidateIdentifier) {
        var participant, canVote;
        return _regenerator.default.wrap(function (_context) {
          while (1) switch (_context.prev = _context.next) {
            case 0:
              _context.next = 1;
              return this.participantDataProvider.getCurrentParticipant();
            case 1:
              participant = _context.sent;
              if (participant) {
                _context.next = 2;
                break;
              }
              return _context.abrupt("return", new _VoteResult.default(false, "Inicia sesión para poder participar"));
            case 2:
              _context.next = 3;
              return this.voteChecker.canVote(contestIdentifier);
            case 3:
              canVote = _context.sent;
              if (!canVote.result) {
                _context.next = 5;
                break;
              }
              _context.next = 4;
              return this.call(participant, contestIdentifier, candidateIdentifier);
            case 4:
              return _context.abrupt("return", _context.sent);
            case 5:
              return _context.abrupt("return", canVote);
            case 6:
            case "end":
              return _context.stop();
          }
        }, _callee, this);
      }));
      function vote(_x, _x2) {
        return _vote.apply(this, arguments);
      }
      return vote;
    }()
    /**
     * Votes a candidate
     */
    )
  }, {
    key: "call",
    value: (function () {
      var _call = (0, _asyncToGenerator2.default)(/*#__PURE__*/_regenerator.default.mark(function _callee2(participant, contestIdentifier, candidateIdentifier) {
        var response, _t;
        return _regenerator.default.wrap(function (_context2) {
          while (1) switch (_context2.prev = _context2.next) {
            case 0:
              _context2.prev = 0;
              _context2.next = 1;
              return fetch(this.getEndpointPath() + this.endpoint, {
                method: "POST",
                body: JSON.stringify({
                  participant: participant,
                  contest: contestIdentifier,
                  candidate: candidateIdentifier
                }),
                headers: {
                  "Content-type": "application/json; charset=UTF-8"
                }
              });
            case 1:
              response = _context2.sent;
              return _context2.abrupt("return", this.handleResponse(participant, contestIdentifier, candidateIdentifier, response));
            case 2:
              _context2.prev = 2;
              _t = _context2["catch"](0);
              console.log("En el catch", _t);
              return _context2.abrupt("return", new _VoteResult.default(false, _t));
            case 3:
            case "end":
              return _context2.stop();
          }
        }, _callee2, this, [[0, 2]]);
      }));
      function call(_x3, _x4, _x5) {
        return _call.apply(this, arguments);
      }
      return call;
    }()
    /**
     * Handles response and return IVoteResult
     * @param response
     * @returns
     */
    )
  }, {
    key: "handleResponse",
    value: (function () {
      var _handleResponse = (0, _asyncToGenerator2.default)(/*#__PURE__*/_regenerator.default.mark(function _callee3(participant, contestIdentifier, candidateIdentifier, response) {
        var data;
        return _regenerator.default.wrap(function (_context3) {
          while (1) switch (_context3.prev = _context3.next) {
            case 0:
              _context3.next = 1;
              return response.json();
            case 1:
              data = _context3.sent;
              if (!(response.ok && data.result)) {
                _context3.next = 2;
                break;
              }
              this.saveToStorage(participant, contestIdentifier, candidateIdentifier);
              return _context3.abrupt("return", new _VoteResult.default(true, ""));
            case 2:
              return _context3.abrupt("return", new _VoteResult.default(false, data.message));
            case 3:
            case "end":
              return _context3.stop();
          }
        }, _callee3, this);
      }));
      function handleResponse(_x6, _x7, _x8, _x9) {
        return _handleResponse.apply(this, arguments);
      }
      return handleResponse;
    }()
    /**
     * Storage vote
     * @param participant
     * @param candidateIdentifier
     */
    )
  }, {
    key: "saveToStorage",
    value: function saveToStorage(participant, contestId, candidateIdentifier) {
      if (this.storager) {
        this.storager.set(contestId, candidateIdentifier);
      }
    }

    /**
     * Gets the root path from the current URL
     * @returns
     */
  }, {
    key: "getEndpointPath",
    value: function getEndpointPath() {
      return "/" + document.location.pathname.split("/").find(function (part) {
        return part != "";
      });
    }
  }]);
}();