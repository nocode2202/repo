// Node.js + MongoDB simple blog backend using Express + Mongoose
// Run: npm init -y && npm i express mongoose && node 38_node_mongodb_blog.js
const express = require("express");
const mongoose = require("mongoose");
const app = express();
app.use(express.json());

const MONGO_URL =
  process.env.MONGO_URL || "mongodb://localhost:27017/wp_prac_blog";
mongoose
  .connect(MONGO_URL)
  .then(() => console.log("Mongo connected"))
  .catch((err) => console.error(err));

const Post = mongoose.model(
  "Post",
  new mongoose.Schema(
    {
      title: { type: String, required: true },
      content: { type: String, required: true },
    },
    { timestamps: true }
  )
);

app.get("/posts", async (req, res) =>
  res.json(await Post.find().sort({ createdAt: -1 }))
);
app.post("/posts", async (req, res) => {
  const { title, content } = req.body;
  const post = await Post.create({ title, content });
  res.status(201).json(post);
});

const PORT = process.env.PORT || 4000;
app.listen(PORT, () => console.log(`Blog backend on http://localhost:${PORT}`));

/*
Viva Q&A (Node + MongoDB + Mongoose)
1) Mongoose model/schema?
   - Define fields and types
   - Adds validation
   - Interacts with collection
2) Connection handling?
   - mongoose.connect(url)
   - Handle success/error
   - Close on shutdown
3) CRUD endpoints?
   - GET list, POST create
   - Add GET/:id, PUT, DELETE as needed
   - Return proper codes
4) Validation?
   - Schema required fields
   - Additional custom checks
   - Return 400 on invalid
5) Security basics?
   - Validate/sanitize input
   - Limit query results
   - Avoid exposing internals
6) Indexes?
   - Create for frequent queries
   - Unique where needed
   - Monitor perf
7) ObjectId vs string ids?
   - Mongo uses ObjectId by default
   - Strings possible but uncommon
   - Validate id format
8) Error handling?
   - try/catch async/await
   - Express error middleware
   - Consistent responses
9) Environment config?
   - Use env vars for URL/port
   - Different dev/prod DBs
   - Don’t commit secrets
10) Testing?
   - Use test DB
   - Mock models or use memory server
   - Seed data for predictable tests
*/

/*
Connection/Run Steps (Node + MongoDB + Mongoose)
1) Install Node.js and MongoDB Community Server.
2) Start MongoDB locally (default port 27017).
3) In repo root, install deps:
   - npm init -y && npm i express mongoose
4) (Optional) Set env var for custom URL:
   - On Windows CMD: set MONGO_URL=mongodb://localhost:27017/wp_prac_blog
5) Run the server:
   - node practicals/38_node_mongodb_blog.js
6) Test endpoints:
   - GET http://localhost:4000/posts
   - POST http://localhost:4000/posts with {"title":"T","content":"C"}
-- End --
*/
