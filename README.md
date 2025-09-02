# Banking App

A simple PHP banking application.

## Prerequisites

- [XAMPP](https://www.apachefriends.org/index.html) installed on your machine.

## Setup and Installation

1.  **Start XAMPP:**
    -   Open the XAMPP Control Panel.
    -   Start the **Apache** and **MySQL** services.

2.  **Place Project in htdocs:**
    -   Copy the `banking_app` project folder.
    -   Paste it inside the `htdocs` directory in your XAMPP installation folder (usually `C:\xampp\htdocs\`).

3.  **Create the Database:**
    -   Open your web browser and go to `http://localhost/phpmyadmin/`.
    -   Click on the **New** button on the left sidebar.
    -   Enter `banking_app` as the database name and click **Create**.

4.  **Import the Database Schema:**
    -   Select the `banking_app` database from the left sidebar.
    -   Click on the **Import** tab.
    -   Click on **Choose File** and select the `schema.sql` file from the `banking_app` project folder.
    -   Click **Go** to import the schema.

5.  **Run the Application:**
    -   Open your web browser and navigate to `http://localhost/banking_app/`.

## Usage

Since there are no default user accounts, you will need to register a new account from the application's login page to start using it.