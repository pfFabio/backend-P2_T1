# Imagem base oficial do PHP 8.4
FROM php:8.4-apache


RUN apt-get update && \
    apt-get install -y \
    libzip-dev \
    libicu-dev \
    libpq-dev \
    && rm -rf /var/lib/apt/lists/*

# 2. Instala e habilita as extensões pdo e pdo_mysql
# O 'docker-php-ext-install' é a maneira canônica de instalar extensões em imagens oficiais do PHP.
RUN docker-php-ext-install pdo pdo_mysql

# Copiar os arquivos da pasta src para o diretório padrão do Apache
COPY src/ /var/www/html/

# Habilitar um módulo padrão rewrite (rotas) (??? tendi nada)
# Nota do repositório: esse comando ativa o mod_rewrite, que permite que URLs sejam reescritas para formatos
# mais legíveis por humanos (example.com/?page=about >> example.com/about)
# Dê uma olhada depois: https://www.digitalocean.com/community/tutorials/how-to-rewrite-urls-with-mod_rewrite-for-apache-on-ubuntu-20-04
RUN a2enmod rewrite

# Expor a porta 80
EXPOSE 80