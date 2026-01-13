# Stage 1: Берём бинарник RoadRunner 2025
FROM ghcr.io/roadrunner-server/roadrunner:2025.1.4 AS rr

# Stage 2: PHP CLI
FROM php:8.3-cli

ARG USER_ID
ARG GROUP_ID
RUN usermod -u ${USER_ID} www-data && groupmod -g ${GROUP_ID} www-data

# Копируем бинарник RR
COPY --from=rr /usr/bin/rr /usr/local/bin/rr

# Устанавливаем нужные пакеты и расширения
RUN apt-get update && apt-get install -y \
    git unzip \
    libpq-dev \
    && docker-php-ext-install sockets pcntl pdo pdo_pgsql pgsql \
    && pecl install xdebug \
    && docker-php-ext-enable xdebug \
    && rm -rf /var/lib/apt/lists/*

# Устанавливаем Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Установка protoc
RUN apt-get update && apt-get install -y unzip wget

# Устанавливаем protoc
RUN PROTOC_ZIP=protoc-32.1-linux-x86_64.zip && \
    wget https://github.com/protocolbuffers/protobuf/releases/download/v32.1/$PROTOC_ZIP && \
    unzip -o $PROTOC_ZIP -d /usr/local bin/protoc && \
    unzip -o $PROTOC_ZIP -d /usr/local include/* && \
    rm -f $PROTOC_ZIP

USER "${USER_ID}:${GROUP_ID}"

# Рабочая директория
WORKDIR /backend

# Копируем код проекта
COPY backend /backend

# По умолчанию запускаем php interactive shell
CMD ["php", "-a"]
