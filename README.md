# Mediaslide Package & Recipient Tracking System

A comprehensive Laravel API system for tracking package deliveries and recipient interactions in the modeling industry.

## Overview

This system allows bookers to send curated packages of models to recipients, who can then view, shortlist, comment, or download model details. The system includes comprehensive analytics and per-recipient versioning to ensure recipients see packages as they were when sent.

## Features

- **Package Management**: Create, update, and manage model packages
- **Recipient Tracking**: Track recipient interactions and engagement
- **Event Analytics**: Comprehensive event tracking and analytics
- **Version Control**: Per-recipient package versioning
- **Scalable Design**: Optimized for millions of events
- **Service Layer Architecture**: Clean separation of business logic

## Database Schema

### Core Tables

1. **users** - Bookers and recipients (extends Laravel's default users table)
2. **models** - Model profiles and information
3. **packages** - Package definitions and metadata
4. **package_versions** - Version history for packages
5. **package_models** - Many-to-many relationship with versioning
6. **recipients** - Package recipients and their status
7. **events** - All recipient interactions and activities
8. **comments** - Comments on packages or models
9. **shortlists** - Recipient shortlisted models
10. **downloads** - Model download tracking

### Key Design Decisions

- **Per-recipient versioning**: Each recipient sees the package as it was when sent
- **Event partitioning**: Events table partitioned by year for performance
- **Comprehensive indexing**: Optimized for analytics queries
- **JSON event data**: Flexible event metadata storage
- **Cascade deletes**: Proper data integrity maintenance

## Installation

### Prerequisites

- PHP 8.1 or higher
- Composer
- MySQL 8.0 or higher (or SQLite for development)
- Laravel 12.x

### Setup

1. **Clone and install dependencies:**
   ```bash
   cd mediaslide-tracking
   composer install
   ```

2. **Environment setup:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Database configuration:**
   Update your `.env` file with database credentials:
   
   **For MySQL:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=mediaslide_tracking
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```
   
   **For SQLite (development):**
   ```env
   DB_CONNECTION=sqlite
   DB_DATABASE=database/database.sqlite
   ```

4. **Run migrations:**
   ```bash
   php artisan migrate
   ```

5. **Start the development server:**
   ```bash
   php artisan serve
   ```

The API will be available at `http://localhost:8000/api`

## API Documentation (Swagger)

The API includes comprehensive interactive documentation powered by Swagger UI. You can access the complete API documentation at:

**Swagger UI**: `http://localhost:8000/api/documentation`

### Features
- **Interactive Testing**: Test all API endpoints directly from the browser
- **Complete Documentation**: All endpoints, parameters, and responses are documented
- **Request/Response Examples**: See example requests and responses for each endpoint
- **Grouped by Resource**: Endpoints are organized by Models, Packages, Recipients, and Events
- **Parameter Validation**: See required fields and validation rules for each endpoint

### Using Swagger UI
1. Navigate to `http://localhost:8000/api/documentation`
2. Expand any endpoint to see its details
3. Click "Try it out" to test the endpoint
4. Fill in the required parameters and click "Execute"
5. View the response and status code

The Swagger documentation is automatically generated from OpenAPI annotations in the controller files and updates when you regenerate the documentation using:
```bash
php artisan l5-swagger:generate
```

## API Endpoints

### Models

- `GET /api/models` - List all models (with pagination and search)
- `POST /api/models` - Create a new model
- `GET /api/models/{id}` - Get model details
- `PUT /api/models/{id}` - Update model
- `DELETE /api/models/{id}` - Delete model
- `GET /api/models/active` - Get active models only
- `GET /api/models/{id}/stats` - Get model statistics

### Packages

- `GET /api/packages` - List all packages
- `POST /api/packages` - Create a new package
- `GET /api/packages/{id}` - Get package details
- `PUT /api/packages/{id}` - Update package
- `DELETE /api/packages/{id}` - Delete package
- `GET /api/packages/{id}/version/{version}` - Get package by version
- `POST /api/packages/{id}/send` - Send package to recipients
- `POST /api/packages/{id}/models` - Add models to package
- `DELETE /api/packages/{id}/models` - Remove models from package
- `GET /api/packages/{id}/stats` - Get package statistics

### Recipients

- `GET /api/recipients` - List all recipients
- `POST /api/recipients` - Create a new recipient
- `GET /api/recipients/{id}` - Get recipient details
- `PUT /api/recipients/{id}` - Update recipient
- `DELETE /api/recipients/{id}` - Delete recipient
- `POST /api/recipients/{id}/view-package` - Mark package as viewed
- `POST /api/recipients/{id}/view-model/{modelId}` - Track model view
- `POST /api/recipients/{id}/shortlist/{modelId}` - Add to shortlist
- `DELETE /api/recipients/{id}/shortlist/{modelId}` - Remove from shortlist
- `POST /api/recipients/{id}/download/{modelId}` - Track model download
- `POST /api/recipients/{id}/comment` - Add comment
- `GET /api/recipients/{id}/activity` - Get recipient activity
- `GET /api/recipients/{id}/stats` - Get recipient statistics

### Events & Analytics

- `GET /api/events` - List all events
- `GET /api/events/recipient/{recipientId}` - Get events by recipient
- `GET /api/events/package/{packageId}` - Get events by package
- `GET /api/events/model/{modelId}` - Get events by model
- `GET /api/events/type/{eventType}` - Get events by type
- `GET /api/events/date-range` - Get events by date range
- `GET /api/events/stats` - Get event statistics
- `GET /api/events/top-models` - Get top performing models
- `GET /api/events/recipient/{recipientId}/engagement` - Get recipient engagement metrics
- `GET /api/events/package/{packageId}/performance` - Get package performance metrics
- `POST /api/events/cleanup` - Clean up old events

## Service Layer Architecture

The system uses a service layer pattern to separate business logic from controllers:

### ModelService
- Model CRUD operations
- Search functionality
- Statistics generation

### PackageService
- Package management
- Version control
- Model association
- Sending packages

### RecipientService
- Recipient management
- Event tracking
- Activity monitoring
- Engagement metrics

### EventService
- Event analytics
- Performance metrics
- Data cleanup
- Reporting

## Usage Examples

### Creating a Package

```bash
curl -X POST http://localhost:8000/api/packages \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Summer Fashion Models",
    "description": "Curated selection of summer fashion models",
    "booker_id": 1,
    "model_ids": [1, 2, 3, 4]
  }'
```

### Sending Package to Recipients

```bash
curl -X POST http://localhost:8000/api/packages/1/send \
  -H "Content-Type: application/json" \
  -d '{
    "recipients": [
      {"email": "client1@example.com", "name": "Client One"},
      {"email": "client2@example.com", "name": "Client Two"}
    ]
  }'
```

### Tracking Recipient Actions

```bash
# Mark package as viewed
curl -X POST http://localhost:8000/api/recipients/1/view-package

# Track model view
curl -X POST http://localhost:8000/api/recipients/1/view-model/2

# Add to shortlist
curl -X POST http://localhost:8000/api/recipients/1/shortlist/2

# Track download
curl -X POST http://localhost:8000/api/recipients/1/download/2 \
  -H "Content-Type: application/json" \
  -d '{"download_type": "details"}'
```

## Database Performance Considerations

### Indexing Strategy

- **Primary keys**: All tables have auto-incrementing primary keys
- **Foreign keys**: Properly indexed for join performance
- **Composite indexes**: For common query patterns
- **Event table**: Partitioned by year for better performance

### Scalability Features

- **Event partitioning**: Events table partitioned by year
- **Efficient queries**: Optimized for analytics workloads
- **Pagination**: All list endpoints support pagination
- **Selective loading**: Relationships loaded only when needed

## Analytics Capabilities

### Package Analytics
- Total views, shortlists, downloads
- Recipient engagement rates
- Model performance within packages

### Recipient Analytics
- Activity timeline
- Engagement metrics
- Interaction patterns

### Model Analytics
- Performance across packages
- Download statistics
- Comment and shortlist counts

## Security Considerations

- **Input validation**: All endpoints validate input data
- **SQL injection protection**: Using Eloquent ORM
- **XSS protection**: Proper data sanitization
- **Rate limiting**: Consider implementing for production