FROM ramingo92/magento-php-nginx:php-8.3

COPY --chown=nginx:nginx  /docker/conf/php/php.ini /etc/php83/php.ini
COPY --chown=nginx:nginx src/ /var/www/html/

RUN chmod +x /var/www/html/bin/check_cron.sh

COPY /docker/conf/php/php.ini /usr/local/etc/php/php.ini
RUN php_memory_limit="$(php --ini)" && echo $php_memory_limit

COPY --chown=nginx:nginx /docker/conf/nginx/default.conf /etc/nginx/conf.d/default.conf

COPY --chown=nginx:nginx  /docker/conf/nginx/header_params /etc/nginx/header_params
COPY --chown=nginx:nginx  /docker/conf/supervisord/supervisord.conf /etc/supervisord/supervisord.conf
COPY --chown=nginx:nginx  /docker/conf/supervisord/supervisord-cronjob.conf /etc/supervisord-cronjob.conf
COPY --chown=nginx:nginx  /docker/conf/cron/nginx /etc/crontabs/nginx

# Install Dependencies
#RUN sudo --user=nginx  /usr/bin/composer install --working-dir=/var/www/html
USER nginx
WORKDIR /var/www/html
RUN  /usr/bin/composer install
RUN  /usr/bin/composer dump-autoload

# Copy env yaml
#COPY  --chown=nginx:nginx /config/.magento.env.yaml /var/www/html/
#COPY  --chown=nginx:nginx /config/config.php /var/www/html/app/etc/

# Copy Pub files
COPY /src/pub/media /var/www/html/pub/media

# Deploy
#RUN su -s /bin/bash nginx -c "/var/www/html/vendor/bin/ece-tools build:generate" && rm -Rf /var/www/html/var/view_preprocessed && rm -f app/etc/env.php
RUN  /var/www/html/vendor/bin/ece-tools build:generate

#COPY /config/configCorrect.php /var/www/html/app/etc/config.php

RUN rm -Rf /var/www/html/var/view_preprocessed
RUN rm -f app/etc/env.php

WORKDIR /var/www/html
RUN  /usr/bin/composer dump-autoload


ARG BUILD_NUMBER=0
RUN echo "$(/usr/bin/envsubst < /etc/nginx/header_params)" > /etc/nginx/header_params \
    && sed -i -e "s#id_prefix: \"cache_\"#id_prefix: \"${BUILD_NUMBER}_\"#g" /var/www/html/.magento.env.yaml
