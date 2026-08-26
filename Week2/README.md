# Multi-Channel Catalog Sync

A Laravel-based catalog synchronization system that sends products to two independent mock channel APIs.

The project demonstrates how a delivery-platform-style integration can synchronize a product catalog across multiple external channels while keeping failures isolated between channels.

## Project Overview

The system synchronizes products from the Laravel product catalog to two mock external channels:

- Channel A
- Channel B

Each channel has a different JSON response format.

The synchronization process uses Laravel Queue Jobs so that each channel can operate independently.

## Architecture

The synchronization flow is:

```text
Product Catalog
       |
       v
SyncCatalogJob
       |
       +--------------------+
       |                    |
       v                    v
SyncChannelAJob       SyncChannelBJob
       |                    |
       v                    v
   Channel A API        Channel B API
       |                    |
       +---------+----------+
                 |
                 v
          Sync Status DB
                 |
                 v
        Blade Dashboard
````

## Main Components

### SyncCatalogJob

The main orchestration job.

It retrieves all products and dispatches:

* `SyncChannelAJob`
* `SyncChannelBJob`

for every product.

This keeps the channel synchronization processes independent.

### SyncChannelAJob

Sends a product to Channel A.

Channel A returns data using this structure:

```json
{
    "success": true,
    "channel": "Channel A",
    "data": {
        "product_name": "Product Name",
        "product_price": 100
    }
}
```

### SyncChannelBJob

Sends a product to Channel B.

Channel B uses a different response structure:

```json
{
    "status": "accepted",
    "platform": "Channel B",
    "product": {
        "title": "Product Name",
        "price": 100,
        "available": true
    }
}
```

## Failure Isolation

Each channel has its own synchronization Job.

If Channel A fails, Channel B can continue synchronizing independently.

Example:

```text
Product
   |
   +----> Channel A ❌
   |
   +----> Channel B ✅
```

This prevents a failure in one external channel from stopping synchronization with the other channel.

## Retry Logic

The channel Jobs use Laravel queue retry functionality.

Configuration:

* Attempts: 3
* Backoff: 10 seconds
* Backoff: 20 seconds
* Backoff: 40 seconds

This provides exponential-style backoff for transient failures.

## Structured Logging

Synchronization events are written to the dedicated `sync` log channel.

The system records:

* Product ID
* Channel
* Successful synchronization
* Failed synchronization
* HTTP status
* Error messages
* Job start and completion

Example:

```text
Channel A sync successful
product_id: 1
channel: A
```

## Sync Status Tracking

Synchronization status is stored in the `sync_statuses` database table.

Each record contains:

* Product
* Channel
* Status
* Message
* Last synchronization time

Supported statuses:

* `syncing`
* `success`
* `failed`

The `SyncStatus` model provides the relationship between a synchronization record and its product.

## Dashboard

The project includes a Blade dashboard available at:

```text
/sync-dashboard
```

The dashboard displays:

* Total synchronization records
* Successful synchronizations
* Failed synchronizations
* Currently syncing products
* Product name
* Channel
* Synchronization status
* Status message
* Last synchronization time

The dashboard automatically refreshes every 5 seconds to display updated synchronization information from the database.

## Testing

The project contains automated tests covering the synchronization system and dashboard.

The Capstone-specific tests cover:

* Channel failure isolation
* Retry configuration
* Exponential backoff
* Structured logging
* Database synchronization status
* Channel A synchronization
* Channel B synchronization
* Catalog synchronization
* Dashboard status display
* Dashboard empty state
* Dashboard syncing state
* Multiple products on the dashboard

The latest full test run:

```text
55 passed
127 assertions
```

## Technology Stack

* Laravel
* PHP
* Laravel Queue
* Laravel Eloquent
* Blade
* SQLite for testing
* Laravel HTTP Client
* Pest testing
* Git
* GitHub

## Key Design Decisions

### Independent Channel Jobs

Each external channel has its own Job instead of combining both channels into one Job.

This makes failure isolation easier and allows each channel to be retried independently.

### Catalog Orchestration

`SyncCatalogJob` is responsible only for coordinating the synchronization process.

The actual communication with each channel remains inside its dedicated Job.

### Database Status Tracking

Synchronization results are stored in the database instead of relying only on log files.

This allows the dashboard to display the current synchronization state.

### Mock Channel APIs

Two local mock APIs were created to simulate external platforms with different response formats.

This allows the integration logic to be tested without depending on real external services.

## Next Steps

Possible improvements for a production-ready implementation include:

1. Add authentication and authorization to the synchronization dashboard.
2. Add manual "Sync Now" functionality.
3. Add filtering by channel, status, and product.
4. Add pagination for large product catalogs.
5. Add more detailed failure history and retry information.
6. Add Laravel Horizon for queue monitoring.
7. Replace the mock channel APIs with real external integrations.
8. Add monitoring and alerting for repeated synchronization failures.
9. Improve the dashboard with real-time broadcasting instead of periodic page refreshes.

## Project Status

The Week 8 Capstone implementation currently includes:

* Two mock channel APIs
* Independent channel synchronization Jobs
* Catalog synchronization orchestration
* Failure isolation
* Retry and exponential backoff
* Structured synchronization logging
* Database synchronization status tracking
* Blade synchronization dashboard
* Automated tests
* Git version control