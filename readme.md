![image](public/docs/.gitbook/assets/digidocu_mokup.jpg)
# GED
GED é um sistema de gerenciamento de documentos criado com laravel. Que fornece uma maneira fácil de gerenciar documentos com recursos como permissões, redimensionar e compactar imagens, combinar várias imagens em um único PDF, compactar todos os arquivos etc.

## Instalação
1. Clone o repositório [aqui](https://github.com/Iop-Ebam/ged-iop).
2. Execute `composer install`.
3. Copie e configure o arquivo `.env`.
4. Crie um banco de dados e mude `DB_DATABASE` no arquivo `.env`.
5. Migre o banco de dados: `php artisan migrate`.
6. Execute `php artisan key:generate`.
7. Execute `php artisan db:seed` (Pra gerar o super-admin e configurações basicas).
8. Visite a URL no navegador.

##### Credencial login padrão para super admin
| Usuário | Senha |
|---------|----------|
| super   | 123456   |
 
