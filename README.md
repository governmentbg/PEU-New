# РД 20 35 15.07.2025

This software was created to serve the state administration's need to quickly create websites. It consists of two major parts: site and admin.
The site folder contains the source code of the front facing site, where as the admin folder contains the source code and database files for the administration panel.

Installation

Clone this repository: git clone ...
Navigate to admin dir
Run composer install in the root of the project - this will install server side dependencies
Run composer post-install in the root of the project - this will install client side dependencies, as well as create a config file and prompt you for a database config and populate the database

Verify installation

Open public/statuschecker.php in your browser to check that the system is configured properly and that all server requirements are met
Open public/ in any modern browser

Development

Run composer tools to install all needed development tools
Run composer phpstan to perform a static analysis on the code before pushing
Run composer psalm to perform additional static analysis on the code before pushing
Run composer phpcs to perform a coding style check before pushing (PSR-12)
Run composer test to run all configured tests on your installation

Deploy
Use scripts\deploy.php or complete the following steps manually:

Make sure DEBUG is set to FALSE in the .env file
Set STATUS_CHECKER_USER and STATUS_CHECKER_PASS in the .env file
Change SIGNATUREKEY and ENCRYPTIONKEY to new values (32 symbols)
Encrypt the passwords in the database using scripts/passwords_encrypt.php
Make sure ENVCACHE is set to TRUE in the .env file and run scripts/cache_env.php to skip parsing the .env file on each request

Conventions
Use utf-8 without BOM for all files. Also make sure to use LF (instead of CRLF), use 4 spaces for indentation (not tabs). Adhere to the Development section of this file - run composer test, composer phpstan, composer phpcs and composer test and correct any errors before pushing any changes.
Licence
European Union Public Licence