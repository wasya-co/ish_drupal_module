# Satire News Clone

A high-performance, lightweight web application built with Hono and Cloudflare Workers. This project serves as a starter template for building modern, edge-deployed web applications.

[cloudflarebutton]

## Project Overview

This project is designed to be a fast, scalable web application template. It leverages the power of Cloudflare Workers and the Hono framework to deliver static assets and dynamic server-side logic with minimal latency, running directly at the network edge.

## Key Features

- **Edge-Ready:** Built specifically for Cloudflare Workers.
- **Hono Framework:** High-performance web framework for the edge.
- **Static Asset Serving:** Optimized serving of HTML, CSS, and JS assets.
- **Modern Tooling:** Uses Bun for package management and script execution.
- **Type-Safe:** TypeScript-configured environment for robust development.

## Technology Stack

- **Framework:** [Hono](https://hono.dev/)
- **Runtime:** Cloudflare Workers
- **Language:** TypeScript
- **Package Manager:** [Bun](https://bun.sh/)
- **Deployment:** Wrangler (Cloudflare CLI)

## Prerequisites

Ensure you have the following installed on your local machine:

- [Bun](https://bun.sh/docs/installation)
- [Wrangler CLI](https://developers.cloudflare.com/workers/wrangler/install-and-update/) (`npm install -g wrangler`)
- A Cloudflare account

## Setup & Installation

1. **Clone the repository:**

   ```bash
   git clone <your-repository-url>
   cd <project-directory>
   ```

2. **Install dependencies:**

   ```bash
   bun install
   ```

3. **Authentication:**
   Authenticate your local Wrangler CLI with your Cloudflare account:

   ```bash
   wrangler login
   ```

## Development

To start the development server locally:

```bash
bun run dev
```

This will run the local development script which watches for file changes and starts the Wrangler process.

## Deployment

This project is configured to deploy directly to Cloudflare Workers via Wrangler.

1. **Deploy to Cloudflare:**

   ```bash
   bun run deploy
   ```

2. **Deploy via One-Click:**

   You can also deploy this project directly to your Cloudflare account using the button below:

   [cloudflarebutton]

## Project Structure

- `public/`: Contains the static frontend assets (`index.html`, `styles.css`, `app.js`).
- `worker/`: Contains the Hono server logic.
- `scripts/`: Development utility scripts.
- `wrangler.jsonc`: Configuration file for Cloudflare Workers.

## License

This project is provided as a starter template. Feel free to modify and use it for your own projects.