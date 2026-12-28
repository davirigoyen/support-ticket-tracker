# Support Ticket Tracker API

RESTful API built with **PHP 8**, **Laravel**, and **MySQL** to manage clients, support tickets, and ticket comments.

## Tech Stack

- **Backend:** PHP 8.5, Laravel
- **Database:** MySQL
- **Architecture:** RESTful API (`apiResource` with `shallow()` nesting)

## Main Features

- Full CRUD for **Clients**, **Tickets**, and **Ticket Comments**
- Route Model Binding & standardized HTTP status codes (`200`, `201`, `204`, `404`, `422`)
- Partial updates (`PATCH`) using `sometimes` validation rules
- Eager loading of relationships (`client`, `assignee`) on ticket responses
- Foreign key constraints (`nullOnDelete` for `assigned_to`)

## API Endpoints

### Clients
| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/api/clients` | List all clients |
| `POST` | `/api/clients` | Create a new client |
| `GET` | `/api/clients/{client}` | Get a single client |
| `PUT/PATCH` | `/api/clients/{client}` | Update a client |
| `DELETE` | `/api/clients/{client}` | Delete a client |

### Tickets
| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/api/tickets` | List all tickets (with `client` and `assignee`) |
| `POST` | `/api/tickets` | Create a new ticket |
| `GET` | `/api/tickets/{ticket}` | Get a single ticket |
| `PUT/PATCH` | `/api/tickets/{ticket}` | Update a ticket (`status`, `priority`, `assigned_to`, etc.) |
| `DELETE` | `/api/tickets/{ticket}` | Delete a ticket |

### Comments (`shallow` nested)
| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/api/tickets/{ticket}/comments` | List comments for a ticket |
| `POST` | `/api/tickets/{ticket}/comments` | Add a comment to a ticket |
| `GET` | `/api/comments/{comment}` | Get a single comment |
| `PUT/PATCH` | `/api/comments/{comment}` | Update a comment |
| `DELETE` | `/api/comments/{comment}` | Delete a comment |

## Local Setup

1. Clone the repository and install dependencies:
   ```bash
   git clone https://github.com/davirigoyen/support-ticket-tracker
   cd support-ticket-tracker
   composer install
   ```

2. Configure environment and database:
   ```bash
   cp .env.example .env
   php artisan key:generate
   php artisan migrate
   ```

3. Start the development server:
   ```bash
   php artisan serve
   ```

## Quick Test (`curl`)

```bash
# Create a ticket
curl -i -X POST [http://127.0.0.1:8000/api/tickets](http://127.0.0.1:8000/api/tickets) \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"client_id":1,"title":"Login error","description":"500 error in production","priority":"high"}'

# Update ticket status
curl -i -X PATCH [http://127.0.0.1:8000/api/tickets/1](http://127.0.0.1:8000/api/tickets/1) \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"status":"in_progress","assigned_to":null}'
```