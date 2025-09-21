#!/bin/bash

# Change directory to your Laravel project's root folder
# php /home/domains/vcm.alkhidmat.org/public_html

/usr/bin/php /home/u844790674/laravel/domains/vcm.alkhidmat.org/public_html/artisan dailytask:sendmail > /dev/null 2>&1

# Run the Laravel Artisan command
php artisan dailytask:sendmail
