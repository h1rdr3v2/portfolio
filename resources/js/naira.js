/** Money the way the market scene shows it: a gain in whole naira, "+₦34,900". */
export const naira = (amount) => `+₦${Math.round(amount).toLocaleString("en-US")}`
