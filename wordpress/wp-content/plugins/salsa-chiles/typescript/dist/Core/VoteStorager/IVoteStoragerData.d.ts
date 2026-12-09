export default interface IVoteStoragerData {
    votes: {
        contestId: string;
        candidateId: string;
    }[];
}
export { IVoteStoragerData };
