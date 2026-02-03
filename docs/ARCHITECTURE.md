# Estrutura inicial do SaaS de SST (MVP)

## Organização de pastas

```
app/
  Models/
    Concerns/        # Traits de domínio (ex.: multi-tenant)
    Scopes/          # Escopos globais (ex.: ProviderScope)
    Provider.php     # Prestador (tenant)
    Company.php      # Empresa cliente
    Establishment.php
    Sector.php
    JobFunction.php
    Risk.php
    RiskInventory.php
    RiskInventoryItem.php
    PgrDocument.php
    Document.php
    Evidence.php
    AuditLog.php
    Role.php
    User.php

database/
  migrations/
    *_create_providers_table.php
    *_create_roles_table.php
    *_create_users_table.php
    *_create_role_user_table.php
    *_create_companies_table.php
    *_create_establishments_table.php
    *_create_sectors_table.php
    *_create_job_functions_table.php
    *_create_risks_table.php
    *_create_risk_inventories_table.php
    *_create_risk_inventory_items_table.php
    *_create_pgr_documents_table.php
    *_create_documents_table.php
    *_create_evidences_table.php
    *_create_audit_logs_table.php

docs/
  ARCHITECTURE.md   # Documento de arquitetura inicial
```

## Principais models (domínio)

- **Provider**: prestador (tenant raiz).
- **Company**: empresas clientes (1:N por Provider).
- **Establishment**: unidades físicas da empresa.
- **Sector**: setores dentro do estabelecimento.
- **JobFunction**: funções exercidas nos setores.
- **Risk**: riscos identificados por função.
- **RiskInventory**: inventário de riscos (base do PGR).
- **RiskInventoryItem**: itens e parâmetros de avaliação do inventário.
- **PgrDocument**: versão imutável do PGR em PDF.
- **Document/Evidence**: armazenamento de evidências e anexos.
- **User/Role**: autenticação e papéis (admin, técnico, cliente).
- **AuditLog**: trilha de auditoria jurídica.

## Migrations iniciais

As migrations já incluem:

- **chaves estrangeiras por provider_id** em todas as tabelas multi-tenant.
- **soft deletes** (exceto logs e tabelas de papéis).
- **versionamento** do PGR com `version` + `company_id` único.
- **referência ao inventário de riscos** em `pgr_documents`.

## Estratégia de multiempresa (multi-tenant)

- **Tenant raiz = Provider** (prestador).
- Todas as tabelas críticas incluem `provider_id`.
- **Escopo global** (`ProviderScope`) aplica filtro por `provider_id` quando o contexto estiver setado.
- **Trait BelongsToProvider** centraliza o relacionamento e a filtragem.

> Observação: o `provider_id` deve ser resolvido via middleware na autenticação e injetado no container (`app()->instance('provider_id', ...)`).

## Estrutura de autenticação e papéis

- **Users** sempre pertencem a um **Provider**.
- **Roles** são globais e associadas a usuários via tabela `role_user`.
- Papéis esperados no MVP:
  - `admin` (gestor do prestador)
  - `tecnico` (responsável técnico)
  - `cliente` (usuário da empresa cliente)

## Estrutura de logs de auditoria

- Tabela `audit_logs` com:
  - `user_id`, `provider_id`
  - ação executada (`action`)
  - referência polimórfica (`auditable_type`, `auditable_id`)
  - metadados adicionais (`metadata`)
  - IP e user-agent

### Diretriz de uso

Todas as ações relevantes devem chamar um serviço de auditoria que registre:

- criação/edição/exclusão de empresas, setores, funções e riscos
- geração e download de PGR
- upload de documentos e evidências
- aprovações técnicas

Essa abordagem assegura rastreabilidade jurídica e alinhamento com o escopo do MVP.
