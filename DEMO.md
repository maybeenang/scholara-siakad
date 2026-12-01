# Isolated demo data

The `DemoSeeder` is opt-in, fictional and intended only for a fresh, disposable SQLite database. It refuses to run unless the application environment is `local` or `testing`, `DEMO_SEED_ENABLED=true`, and the configured SQLite database filename is `demo.sqlite`. Never point the demo environment at an existing database.

In an isolated local environment with dependencies installed, create a new empty `database/demo.sqlite`, configure `DB_CONNECTION=sqlite`, `DB_DATABASE` to its absolute path, and `DEMO_SEED_ENABLED=true`, then run `php artisan migrate --seed --seeder=DemoSeeder`. Use `admin@example.test` / `demo-password` for the local demo. The credentials and data are fictional and must not be exposed publicly. The attendance schema and several write operations remain incomplete.
