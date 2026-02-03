# Algolia Collections Replacement Demo

This project demonstrates how to use the `replaceAllObjectsWithTransformation` method from the Algolia PHP Client v4 to update an index while preserving "Collections".

## Installation

1. Clone the repository or download the files.
2. Ensure you have [Composer](https://getcomposer.org/) installed.
3. Run the dependency installation:
   ```bash
   composer install
   ```

## Configuration

1. Rename the `.env` file (or create a new one) and fill it with your Algolia credentials:
   ```ini
   ALGOLIA_APP_ID=your_app_id
   ALGOLIA_API_KEY=your_admin_api_key
   ALGOLIA_INDEX_NAME=your_index_name
   ALGOLIA_REGION=us
   ```

## How to Run

Simply execute the script via terminal:

```bash
php index.php
```
