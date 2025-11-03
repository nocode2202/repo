// Node.js + Express REST API for products (in-memory store)
// Run: npm init -y && npm i express && node 37_node_express_products_api.js
const express = require("express");
const app = express();
app.use(express.json());

let products = [
  { id: 1, name: "Book A", price: 10 },
  { id: 2, name: "Book B", price: 15 },
];

app.get("/products", (req, res) => res.json(products));
app.get("/products/:id", (req, res) => {
  const p = products.find((x) => x.id === Number(req.params.id));
  if (!p) return res.status(404).json({ error: "Not found" });
  res.json(p);
});
app.post("/products", (req, res) => {
  const { name, price } = req.body;
  const id = products.length ? Math.max(...products.map((p) => p.id)) + 1 : 1;
  const p = { id, name, price };
  products.push(p);
  res.status(201).json(p);
});
app.put("/products/:id", (req, res) => {
  const id = Number(req.params.id);
  const idx = products.findIndex((p) => p.id === id);
  if (idx === -1) return res.status(404).json({ error: "Not found" });
  products[idx] = { ...products[idx], ...req.body, id };
  res.json(products[idx]);
});
app.delete("/products/:id", (req, res) => {
  const id = Number(req.params.id);
  products = products.filter((p) => p.id !== id);
  res.status(204).send();
});

const PORT = process.env.PORT || 3000;
app.listen(PORT, () => console.log(`API running on http://localhost:${PORT}`));

/*
Viva Q&A (Node + Express REST API)
1) What is middleware?
   - Functions on req/res
   - e.g., express.json() parsing
   - Can add auth/logging
2) HTTP status codes?
   - 200 OK, 201 Created, 204 No Content
   - 400/404 client errors
   - 500 server errors
3) Id generation?
   - Increment or UUID
   - Avoid collisions
   - DB usually generates
4) Routing params?
   - app.get('/:id') via req.params
   - Validate/parse to number
   - Handle 404 gracefully
5) Security basics?
   - Validate input
   - Rate limit, CORS config
   - Don’t trust client data
6) Data layer choices?
   - In-memory for demo
   - DB for persistence
   - Repository pattern
7) JSON parsing?
   - express.json() body parser
   - Limit payload size
   - Handle invalid JSON
8) Versioning API?
   - /api/v1/products
   - Backwards compatibility
   - Deprecation policy
9) Error handling?
   - Central error middleware
   - Consistent error shape
   - Proper status codes
10) Testing?
   - Supertest for routes
   - Unit test handlers
   - Mock data layer
*/

/*
Connection/Run Steps (Node + Express)
1) Install Node.js (v16+).
2) In repo root, install deps:
   - npm init -y && npm i express
3) Run the server:
   - node practicals/37_node_express_products_api.js
4) Test endpoints:
   - GET http://localhost:3000/products
   - POST/PUT/DELETE with JSON body via a client (e.g., Postman)
-- End --
*/
