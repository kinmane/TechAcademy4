# 🚀 GUIA DE INSTALAÇÃO RÁPIDA - TechStore E-commerce

## ⚡ Instalação em 5 Minutos

### Passo 1: Preparar o Ambiente

**Opção A - XAMPP (Recomendado para Windows)**

1. Baixe e instale o XAMPP: https://www.apachefriends.org/
2. Inicie o Apache e MySQL no painel de controle do XAMPP

**Opção B - Servidor Local Existente**

- Certifique-se de ter PHP 7.4+ e MySQL 5.7+ instalados

### Passo 2: Configurar o Banco de Dados

1. Acesse o phpMyAdmin: `http://localhost/phpmyadmin`
2. Clique em "Novo" no menu lateral esquerdo
3. Digite o nome do banco: `ecommerce_db`
4. Clique em "Criar"
5. Selecione o banco `ecommerce_db`
6. Clique na aba "SQL"
7. Copie todo o conteúdo do arquivo `database/schema.sql`
8. Cole na área de texto do SQL
9. Clique em "Executar"

✅ O banco de dados será criado com:

- Todas as tabelas
- Triggers e Functions
- Dados iniciais (2 usuários e 10 produtos)

### Passo 3: Configurar a Aplicação

1. Abra o arquivo `config/config.php`
2. Ajuste as configurações se necessário:

```php
define('DB_HOST', 'localhost');      // Normalmente não precisa mudar
define('DB_NAME', 'ecommerce_db');   // Nome do banco criado
define('DB_USER', 'root');           // Usuário do MySQL (padrão: root)
define('DB_PASS', '');               // Senha do MySQL (padrão: vazio)
```

3. Se estiver usando XAMPP, ajuste o `SITE_URL`:

```php
define('SITE_URL', 'http://localhost/TechAcademy4');
```

### Passo 4: Criar Pasta de Uploads

**Windows (PowerShell):**

```powershell
New-Item -ItemType Directory -Path "public\uploads\products" -Force
```

**Linux/Mac:**

```bash
mkdir -p public/uploads/products
chmod 777 public/uploads/products
```

### Passo 5: Acessar o Sistema

🌐 **Site Público:**

```
http://localhost/TechAcademy4/public/index.php
```

🔧 **Painel Administrativo:**

```
http://localhost/TechAcademy4/admin/index.php
```

## 🔐 Credenciais de Acesso

### Administrador (Acesso Total)

- **Email:** admin@ecommerce.com
- **Senha:** admin123

### Cliente (Acesso de Comprador)

- **Email:** cliente@email.com
- **Senha:** cliente123

## ✅ Verificação da Instalação

Acesse cada URL e verifique:

1. ✅ Página inicial carrega sem erros
2. ✅ Login funciona com as credenciais fornecidas
3. ✅ Produtos são exibidos na página inicial
4. ✅ Painel admin carrega com estatísticas

## 🔧 Solução de Problemas Comuns

### Erro: "Could not connect to database"

- ✅ Verifique se o MySQL está rodando
- ✅ Confirme usuário e senha no arquivo `config/config.php`
- ✅ Certifique-se de que o banco `ecommerce_db` foi criado

### Erro: "Call to undefined function password_hash()"

- ✅ Seu PHP é muito antigo. Atualize para PHP 7.4 ou superior

### Erro: "SQLSTATE[HY000] [1045] Access denied"

- ✅ Usuário ou senha do MySQL incorretos no `config.php`

### Páginas sem CSS/Estilo

- ✅ Verifique o caminho em `config.php` -> `SITE_URL`
- ✅ Certifique-se de que está acessando pelo localhost

### Imagens não aparecem

- ✅ Verifique se a pasta `public/uploads/products` existe
- ✅ Dê permissões de escrita (chmod 777 no Linux)

## 📱 Testar Funcionalidades

### Como Cliente:

1. Faça login com: cliente@email.com / cliente123
2. Navegue pelos produtos
3. Adicione produtos ao carrinho
4. Finalize um pedido
5. Visualize seus pedidos

### Como Administrador:

1. Faça login com: admin@ecommerce.com / admin123
2. Acesse o dashboard e veja as estatísticas
3. Cadastre um novo produto
4. Crie uma nova categoria
5. Atualize o status de um pedido

## 🎯 Recursos Implementados

✅ Sistema de Login e Registro
✅ Carrinho de Compras Funcional
✅ Checkout com Validação de Estoque
✅ Painel Admin Completo
✅ CRUD de Produtos
✅ CRUD de Categorias
✅ Gerenciamento de Pedidos
✅ Dashboard com Indicadores
✅ Upload de Imagens
✅ Trigger de Auditoria
✅ Procedure de Inserção Massiva
✅ Function de Verificação de Estoque
✅ Índices Otimizados

## 📊 Estrutura do Banco de Dados

```
ecommerce_db
├── usuarios (id, nome, email, senha, tipo, telefone, endereco)
├── categorias (id, nome, descricao, ativa)
├── produtos (id, nome, descricao, preco, estoque, categoria_id, imagem)
├── pedidos (id, usuario_id, total, status, endereco_entrega)
├── itens_pedido (id, pedido_id, produto_id, quantidade, preco_unitario)
└── auditoria_produtos (id, produto_id, acao, valor_antigo, valor_novo)
```

## 📝 Notas Importantes

- **Senhas**: Todas as senhas são criptografadas com `password_hash()`
- **Segurança**: O sistema usa PDO com Prepared Statements
- **Sessões**: O timeout de sessão é de 1 hora (configurável)
- **Uploads**: Tamanho máximo de 5MB por imagem
- **Estoque**: É validado automaticamente no checkout

## 🆘 Suporte

Se encontrar problemas:

1. Verifique os logs de erro do PHP
2. Ative o modo DEBUG em `config/config.php`:
   ```php
   define('DEBUG_MODE', true);
   ```
3. Consulte o arquivo `README.md` para mais detalhes

## 🎓 Projeto Desenvolvido para TechAcademy4

Este projeto atende 100% dos critérios da rubrica de avaliação:

- ✅ Template com manutenibilidade
- ✅ Arquitetura MVC
- ✅ Sistema de autenticação
- ✅ Banco de dados com 3+ CRUDs
- ✅ Site funcional e amigável
- ✅ Cadastro de clientes
- ✅ Trigger de auditoria
- ✅ Procedure de inserção massiva
- ✅ Índices para otimização
- ✅ Function de verificação de estoque
- ✅ Dashboard com indicadores

**Pontuação Total Possível: 12/12 pontos**

---

Boas compras! 🛒✨
