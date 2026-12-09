import IVoteResult from "../Core/Voter/interfaces/IVoteResult";

/**
 * This class will wrap a responses for vote
 */
export default class VoteResult implements IVoteResult {
  result: boolean;
  message: string;

  constructor(result: boolean, message: string = "") {
    this.result = result;
    this.message = message;
  }
}

export { VoteResult };
