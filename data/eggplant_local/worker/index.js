import { Hono } from 'hono'
import { serveStatic } from 'hono/cloudflare-workers'

const app = new Hono()

// Serve static files from public/
app.use('/*', serveStatic({ root: './public' }))

export default app
