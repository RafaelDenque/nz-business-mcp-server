# NZ Business MCP Server

An open-source MCP server that lets Claude, or any AI agent, look up New Zealand businesses on the NZBN register and validate GST numbers.

This project is in early development.

## Run Locally

You need Docker and Node.js. PHP and Composer run inside the container.

```sh
cp .env.example .env
npm install
npm run build
docker compose up -d --build
docker compose exec php artisan key:generate
docker compose exec php artisan passport:keys
```

This starts the app with MySQL and Redis. The first start sets up the database and installs the Composer packages, so give it a minute or two. The app is then at <http://localhost:8080>.

Sign-in uses GitHub. [Create an OAuth app](https://github.com/settings/applications/new) with `http://localhost:8080/login/github/callback` as the callback URL, then set `GITHUB_CLIENT_ID` and `GITHUB_CLIENT_SECRET` in `.env`.

## Licence

Released under the [MIT Licence](LICENSE).
