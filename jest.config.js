module.exports = {
  roots: ["<rootDir>/frontend", "<rootDir>/frontend/__tests__"],
  transform: {
    "^.+\\.(ts|tsx)$": "ts-jest"
  },
  testRegex: "(/__tests__/.*|(\\.|/)(test|spec))\\.(ts|tsx)$",
  moduleFileExtensions: ["ts", "tsx", "js", "jsx", "json", "node"],
  globals: {
    pageData: { helloMessage: "Hello World from BGA PHP!" }
  },
  testEnvironment: "jsdom"
};
