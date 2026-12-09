const path = require("path");
const webpack = require("webpack");
const dotenv = require("dotenv");
const fs = require("fs"); // to check if the file exists

module.exports = (env) => {
  // Get the root path (assuming your webpack config is in the root of your project!)
  const currentPath = path.join(__dirname);

  // Create the fallback path (the production .env)
  const basePath = currentPath + "/.env";

  // We're concatenating the environment name to our filename to specify the correct env file!
  const envPath = basePath + "." + env.ENVIRONMENT;

  console.log(envPath);

  // Check if the file exists, otherwise fall back to the production .env
  const finalPath = fs.existsSync(envPath) ? envPath : basePath;

  console.log(finalPath);

  // Set the path parameter in the dotenv config
  let fileEnv = dotenv.config({ path: finalPath }).parsed;

  if (fileEnv == undefined) {
    fileEnv = {};
  }

  // reduce it to a nice object, the same as before (but with the variables from the file)
  const envKeys = Object.keys(fileEnv).reduce((prev, next) => {
    prev[`process.env.${next}`] = JSON.stringify(fileEnv[next]);
    return prev;
  }, {});

  return {
    devtool: "source-map",
    entry: ["./dist/index.js"],
    output: {
      library: "VOCPG",
      filename: "index.js",
      path: path.resolve(__dirname, "../js/dist/"),
    },
    plugins: [new webpack.DefinePlugin(envKeys)],
    module: {
      rules: [
        {
          test: /\.css$/,
          use: [{ loader: "style-loader", options: { injectType: "styleTag" } }, "css-loader"],
        },
      ],
    },
  };
};
