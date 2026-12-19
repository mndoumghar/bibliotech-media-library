docker build -t php-pdo-workshop .

docker run --rm php-pdo-workshop php -m

docker run -d --name php-app --network mediatheque-net -p 127.0.0.1:8081:80 php-pdo-workshop

docker cp .\src\index.php php-app:/var/www/html/index.php

docker cp .\src\db.php php-app:/var/www/html/db.php

docker exec php-app php -r "echo 'PDO connected. Members: ', (new PDO('mysql:host=some-mysql;port=3306;dbname=bibliotech;charset=utf8mb4', 'php-reader', 'admin'))->query('SELECT COUNT(*) FROM members')->fetchColumn(), PHP_EOL;"

docker images

docker ps
docker ps -a

docker build -t php-pdo-workshop:v2 .

docker run -d --name app-test --network mediatheque-net -p 127.0.0.1:8082:80 php-pdo-workshop:v2

docker stop app-test

docker logs app-test







docker network create mediatheque-net

docker run -d --name some-mysql --network mediatheque-net -e MYSQL_ROOT_PASSWORD=my-secret-pw -e MYSQL_DATABASE=mediatheque -p 127.0.0.1:3308:3306 -v mediatheque-data:/var/lib/mysql mysql:8.4

docker run -d --name some-phpmyadmin --network mediatheque-net -e PMA_HOST=some-mysql -p 127.0.0.1:8080:80 phpmyadmin:5.2


Get-Content "C:\Users\dd\Desktop\BiblioTech\database\schema.sql" | docker exec -i some-mysql mysql -uroot -pmy-secret-pw

Get-Content "C:\Users\dd\Desktop\BiblioTech\database\seed.sql" | docker exec -i some-mysql mysql -uroot -pmy-secret-pw bibliotech


docker exec -it some-mysql mysql -uroot -p

my-secret-pw

SHOW DATABASES;

USE bibliotech;

SHOW TABLES;

SELECT COUNT(*) FROM members;

EXIT;

docker exec -it some-mysql mysql -uroot -p


CREATE USER 'php-reader'@'%' IDENTIFIED BY 'admin';

GRANT SELECT ON bibliotech.* TO 'php-reader'@'%';

SHOW GRANTS FOR 'php-reader'@'%';

EXIT;

docker exec -it some-mysql mysql -u php-reader -p bibliotech


SELECT * FROM members;

EXIT;


services:
  db:
    image: mysql:8.4
    container_name: mysql-compose
    restart: always
    environment:
      MYSQL_ROOT_PASSWORD: root123
      MYSQL_DATABASE: workshop_db
    ports:
      - "3308:3306"
    volumes:
      - mysql_compose_data:/var/lib/mysql

  phpmyadmin:
    image: phpmyadmin:5.2
    container_name: phpmyadmin
    restart: always
    environment:
      PMA_HOST: db
      PMA_PORT: 3306
    ports:
      - "8080:80"
    depends_on:
      - db

volumes:
  mysql_compose_data: