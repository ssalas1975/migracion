const path = require("path");
const webpack = require("webpack");
const dotenv = require("dotenv");
const fs = require("fs");

module.exports = (env) => {
  const currentPath = path.join(__dirname);
  const basePath = currentPath + "/.env";
  const envPath = basePath + "." + env.ENVIRONMENT;

  console.log(envPath);

  const finalPath = fs.existsSync(envPath) ? envPath : basePath;

  console.log(finalPath);

  let fileEnv = dotenv.config({ path: finalPath }).parsed;

  if (fileEnv == undefined) {
    fileEnv = {};
  }

  const envKeys = Object.keys(fileEnv).reduce((prev, next) => {
    prev[`process.env.${next}`] = JSON.stringify(fileEnv[next]);
    return prev;
  }, {});

  return {
    mode: "production",
    devtool: "source-map",
    entry: ["./dist/index.js"],
    output: {
      library: {
        name: "VOCPG",
        type: "var",
      },
      filename: "index.js",
      path: path.resolve(__dirname, "../js/dist/"),
    },
    plugins: [new webpack.DefinePlugin(envKeys)],
    module: {
      rules: [
        {
          test: /\.css$/,
          use: [
            { loader: "style-loader", options: { injectType: "styleTag" } },
            "css-loader",
          ],
        },
      ],
    },
  };
};
