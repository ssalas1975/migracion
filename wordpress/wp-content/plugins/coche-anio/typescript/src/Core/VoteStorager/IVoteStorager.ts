import IVoteStoragerData from "./IVoteStoragerData";

export default interface IVoteStorager {
  get(): Promise<IVoteStoragerData>;
  set(contestId:string, candidateId: string);
}

export { IVoteStorager };
