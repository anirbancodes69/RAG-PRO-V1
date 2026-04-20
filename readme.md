# 🚀 RAG Pro — Production-Ready Retrieval-Augmented Generation System

A scalable, backend-first RAG system built with **Laravel + Qdrant + OpenAI**, designed to ingest documents, process them asynchronously, and store embeddings for semantic retrieval.

---

# 🧠 Overview

This system allows users to:

* Upload documents (PDF, TXT)
* Automatically parse and clean content
* Chunk large documents intelligently
* Generate embeddings using OpenAI
* Store vectors in Qdrant
* Prepare data for semantic search (Phase 4+)

---

# 🏗️ Architecture

```
User Upload
   ↓
Laravel API
   ↓
Queue Job (Async Processing)
   ↓
Document Parsing (PDF/Text)
   ↓
Text Cleaning (UTF-8 safe)
   ↓
Chunking
   ↓
Embedding (OpenAI)
   ↓
Vector Storage (Qdrant)
```

---

# ⚙️ Tech Stack

* **Backend:** Laravel
* **Queue:** Laravel Queue (Redis/Database)
* **Vector DB:** Qdrant
* **AI:** OpenAI (Embeddings)
* **PDF Parsing:** smalot/pdfparser
* **HTTP Client:** Laravel HTTP (Guzzle)
* **Containerization:** Docker

---

# 📦 Phase 1 — Project Setup

## ✅ Features

* Laravel backend setup
* Docker environment
* Qdrant container setup
* Basic API structure

## 📁 Key Files

* `docker-compose.yml`
* `.env`
* `config/services.php`

## 🔧 Environment Variables

```env
OPENAI_API_KEY=your_key
QDRANT_HOST=http://qdrant:6333
```

---

# 📂 Phase 2 — Document Ingestion Pipeline

## ✅ Features

* File upload API
* Document storage
* Async job processing
* Database structure

## 📁 Tables

### `documents`

| column    | description        |
| --------- | ------------------ |
| id        | primary key        |
| file_path | stored file path   |
| status    | processing / ready |

### `chunks`

| column       | description      |
| ------------ | ---------------- |
| id           | primary key      |
| document_id  | relation         |
| content      | chunk text       |
| embedding_id | vector reference |

---

## 📁 Key Files

* `DocumentController.php`
* `ProcessDocumentJob.php`
* `Document.php`
* `Chunk.php`

---

## 🔄 Flow

```php
Upload → Save → Dispatch Job → Process Async
```

---

# 🧹 Phase 3 — Processing + Vector Storage

---

## 🧩 1. Document Parsing

📁 `DocumentParserService.php`

* Extracts text from PDF using:

```bash
smalot/pdfparser
```

---

## 🧼 2. Text Sanitization

📁 `TextSanitizer.php`

Handles:

* UTF-8 issues
* control characters
* whitespace normalization

---

## ✂️ 3. Chunking

📁 `ChunkingService.php`

* Splits large text into manageable chunks
* Prevents token overflow

---

## 🧠 4. Embeddings

📁 `EmbeddingService.php`

```php
model: text-embedding-3-large
dimension: 3072
```

---

## 🗄️ 5. Vector Storage (Qdrant)

📁 `VectorService.php`

### Collection Schema:

```json
{
  "size": 3072,
  "distance": "Cosine"
}
```

---

## ✅ Important Fixes (Real-world Issues Solved)

### 🔴 UTF-8 Errors

* Fixed using sanitizer

### 🔴 PDF Binary Chunk Issue

* Fixed by proper parsing

### 🔴 Qdrant API Format Issue

* Corrected request structure

### 🔴 Invalid Point IDs

* Switched to UUID

### 🔴 Silent Failures

* Added logging + error handling

---

# 🧪 API Endpoints

## Upload Document

```http
POST /api/upload
```

Form-data:

```
file: PDF/TXT
```

---

## (Phase 4+) Chat Endpoint

```http
POST /api/chat
```

---

# ⚡ Queue Setup

Run worker:

```bash
php artisan queue:work
```

Restart after changes:

```bash
php artisan queue:restart
```

---

# 🧹 Qdrant Commands

## Create Collection

```bash
php artisan rag:init-vector-db
```

## Delete Collection

```bash
php artisan rag:delete-collection
```

---

# 🔍 Debugging Tips

Check logs:

```bash
tail -f storage/logs/laravel.log
```

---

## Common Issues

| Issue          | Cause              |
| -------------- | ------------------ |
| Empty chunks   | PDF parsing failed |
| UTF-8 error    | missing sanitizer  |
| Qdrant empty   | wrong API format   |
| Embedding fail | invalid input      |
| Queue stuck    | worker not running |

---

# ✅ Phase 3 Completion Criteria

* ✔️ File stored
* ✔️ Text parsed correctly
* ✔️ Clean chunks created
* ✔️ Embeddings generated
* ✔️ Qdrant contains vectors
* ✔️ No runtime errors

---

# 🚀 Next Phases

## Phase 4

* Vector search
* Query embedding
* Basic RAG

## Phase 5

* Hybrid search
* Re-ranking
* Context optimization

## Phase 6

* UI + streaming responses
* Multi-user support

---

# 🧠 Key Learnings

* Real RAG systems fail at ingestion, not AI
* Text cleaning is critical
* External APIs must always be validated
* Async pipelines introduce hidden bugs
* Observability is mandatory

---

# 📌 Author Notes

This project is built with a focus on:

* Production readiness
* Debuggability
* Scalability
* Real-world constraints

---

# ⭐ Final Status

```
Phase 1: ✅ Complete
Phase 2: ✅ Complete
Phase 3: ✅ Complete
```

---

Ready for **Phase 4 — Retrieval Engine**
