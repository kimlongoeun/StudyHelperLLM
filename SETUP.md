# Study Helper - quick start

Run these inside this folder (Herd's terminal or VS Code terminal):

    composer install
    copy .env.example .env          (Mac/Linux: cp .env.example .env)
    php artisan key:generate
    php artisan migrate

Then open .env and paste your key:

    ANTHROPIC_API_KEY=your-key-here

Open http://<this-folder-name>.test  (Herd serves it automatically).

Tip: keep the project in your Herd sites folder, not in OneDrive.
OneDrive syncing vendor/ and storage/ makes things slow and can cause errors.
