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
```

The first start installs the Composer packages, so give it a minute or two. The app is then at <http://localhost:8080>.

## Licence

Released under the [MIT Licence](LICENSE).
