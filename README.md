# BCV Exchange Rate API & Dashboard

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)

A modern PHP application to track and visualize the official exchange rates (USD and EUR) from the Central Bank of Venezuela (BCV). This project provides a JSON API and a user-friendly dashboard.

It features a web scraping script that automatically fetches the daily rates and stores them in a MySQL database.

## Features

- **Dashboard UI**: Modern interface with widgets for the latest USD and EUR rates.
- **Historical Chart**: An interactive line chart showing the rate variations over the last 30 days.
- **JSON API**: A simple REST API to get rates programmatically.
- **Date Queries**: The UI allows searching for rates on a specific date or within a date range.
- **Automatic Scraper**: A PHP script to fetch and update the daily rates from the BCV website.

## Tech Stack

- **Backend**: PHP
- **Database**: MySQL
- **Frontend**: Bootstrap 5, Chart.js

## Setup and Installation

This project is designed to run in a local development environment like Laragon, XAMPP, or WAMP.

1.  **Clone the Repository**
    ```sh
    git clone https://github.com/your-username/bcv-api.git
    cd bcv-api
    ```

2.  **Database Setup**
    - Create a new MySQL database. The default name is `bcv_api`, but you can change it.
    - Import the `database.sql` file into your new database. This will create the `exchange_rates` table and populate it with some sample data.
    ```sh
    mysql -u your_user -p your_database_name < database.sql
    ```

3.  **Configure Database Connection**
    - Open the `config/database.php` file.
    - Update the `$DB_HOST`, `$DB_NAME`, `$DB_USER`, and `$DB_PASS` variables to match your database credentials. For a default Laragon setup, you might not need to change anything.

4.  **Run the Project**
    - Point your local web server (e.g., Apache in Laragon) to the project's root directory.
    - Open your web browser and navigate to the project's URL (e.g., `http://bcv-api.test` or `http://localhost/bcv-api`).

## API Documentation

### Get Latest Rate

Retrieves the most recent exchange rate.

- **URL**: `/api/latest.php`
- **Method**: `GET`
- **Success Response (200)**:
  ```json
  {
    "id": 1,
    "rate_date": "2026-01-23",
    "usd_rate": "353.1000",
    "eur_rate": "404.5000",
    "created_at": "2026-01-23 10:00:00"
  }
  ```

### Get Rate by Date

Retrieves the exchange rate for a specific date.

- **URL**: `/api/date.php`
- **Method**: `GET`
- **Query Parameters**:
  - `date` (string, required): The date in `YYYY-MM-DD` format.
- **Example**: `/api/date.php?date=2026-01-22`

### Get Rates by Date Range

Retrieves exchange rates for a date range.

- **URL**: `/api/range.php`
- **Method**: `GET`
- **Query Parameters**:
  - `from` (string, required): The start date in `YYYY-MM-DD` format.
  - `to` (string, required): The end date in `YYYY-MM-DD` format.
- **Example**: `/api/range.php?from=2026-01-20&to=2026-01-22`

## Automatic Updates

The exchange rates can be updated automatically by running the scraper script. The `index.php` page triggers this update if the latest rate in the database is not from the current day.

You can also set up a cron job (or a scheduled task on Windows) to run the `scraper/update_daily.php` script periodically.

```sh
# Example of running the scraper manually
php scraper/update_daily.php
```

## License

This project is open-source and available under the [MIT License](LICENSE).

---

Created with ❤️ by **Robert Arias (robertjota)**.