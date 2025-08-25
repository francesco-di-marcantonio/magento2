FROM ramingo92/magento-php-nginx:php-8.3

COPY /docker/conf/php/magento.ini /etc/php83/conf.d/
COPY --chown=nginx:nginx src/ /var/www/html/

WORKDIR /var/www/html
RUN  /usr/bin/composer dump-autoload
RUN composer install
RUN /var/www/html/vendor/bin/ece-tools build:generate
RUN  rm -Rf /var/www/html/var/view_preprocessed && rm -f app/etc/env.php

COPY  --chown=nginx:nginx  /docker/conf/nginx/default.conf /etc/nginx/conf.d/default.conf
#RUN chown -R nginx:nginx  /etc/nginx/conf.d/default.conf
COPY --chown=nginx:nginx  /docker/conf/nginx/header_params /etc/nginx/header_params
#RUN chown -R nginx:nginx /etc/nginx/header_params
COPY  --chown=nginx:nginx  /docker/conf/supervisord/supervisord.conf /etc/supervisord/supervisord.conf
COPY  --chown=nginx:nginx  /docker/conf/supervisord/supervisord-cronjob.conf /etc/supervisord/supervisord-cronjob.conf
COPY  --chown=nginx:nginx  /docker/conf/supervisord/supervisord.conf /etc/supervisord/supervisord.ini
COPY  --chown=nginx:nginx  /docker/conf/supervisord/supervisord-cronjob.conf /etc/supervisord/supervisord-cronjob.ini

#COPY /docker/conf/cron/nginx /etc/crontabs/nginx
# php permission, move to container php
#RUN mkdir /var/log/php
#RUN chown nginx:nginx /var/log/php
ARG BUILD_NUMBER=0
RUN echo "$(/usr/bin/envsubst < /etc/nginx/header_params)" > /etc/nginx/header_params
RUN sed -i -e "s#id_prefix: \"cache_\"#id_prefix: \"${BUILD_NUMBER}_\"#g" /var/www/html/.magento.env.yaml