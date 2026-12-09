"use strict";
Object.defineProperty(exports, "__esModule", { value: true });
exports.VoteResult = void 0;
/**
 * This class will wrap a responses for vote
 */
var VoteResult = /** @class */ (function () {
    function VoteResult(result, message) {
        if (message === void 0) { message = ""; }
        this.result = result;
        this.message = message;
    }
    return VoteResult;
}());
exports.VoteResult = VoteResult;
exports.default = VoteResult;
