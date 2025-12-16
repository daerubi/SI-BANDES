# Contributing to CMS Bansos Desa

First off, thank you for considering contributing to CMS Bansos Desa! It's people like you that make this project better for everyone.

## Table of Contents

- [Code of Conduct](#code-of-conduct)
- [How Can I Contribute?](#how-can-i-contribute)
- [Development Setup](#development-setup)
- [Coding Standards](#coding-standards)
- [Commit Guidelines](#commit-guidelines)
- [Pull Request Process](#pull-request-process)
- [Reporting Bugs](#reporting-bugs)
- [Suggesting Features](#suggesting-features)

---

## Code of Conduct

This project and everyone participating in it is governed by our Code of Conduct. By participating, you are expected to uphold this code.

### Our Standards

- Be respectful and inclusive
- Accept constructive criticism gracefully
- Focus on what is best for the community
- Show empathy towards other community members

---

## How Can I Contribute?

### Reporting Bugs

Before creating bug reports, please check the existing issues to avoid duplicates.

**When submitting a bug report, include:**
- Clear and descriptive title
- Steps to reproduce the issue
- Expected behavior
- Actual behavior
- Screenshots (if applicable)
- Environment details (OS, PHP version, browser, etc.)
- Error messages and logs

### Suggesting Features

Feature suggestions are welcome! Please provide:
- Clear and descriptive title
- Detailed description of the proposed feature
- Use cases and benefits
- Possible implementation approach
- Mockups or examples (if applicable)

### Code Contributions

1. **Fork the repository**
2. **Create a feature branch**
   ```bash
   git checkout -b feature/amazing-feature
   ```
3. **Make your changes**
4. **Test thoroughly**
5. **Commit your changes**
6. **Push to your fork**
7. **Open a Pull Request**

---

## Development Setup

### Prerequisites

- PHP 7.4+
- MySQL 5.7+
- Composer
- Node.js 14+
- Git

### Setup Steps

1. **Clone your fork**
   ```bash
   git clone https://github.com/YOUR_USERNAME/cms-bansos-desa.git
   cd cms-bansos-desa
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Setup environment**
   ```bash
   cp .env.example .env
   # Edit .env with your local database credentials
   ```

4. **Create database**
   ```bash
   mysql -u root -p
   CREATE DATABASE bansos_desa_dev;
   ```

5. **Import schema**
   ```bash
   mysql -u root -p bansos_desa_dev < database/schema_mysql.sql
   ```

6. **Build assets**
   ```bash
   npm run dev
   ```

7. **Start development server**
   ```bash
   php -S localhost:8000 -t public
   ```

---

## Coding Standards

### PHP

Follow **PSR-12** coding standard.

```php
<?php

namespace App\Controllers;

class ExampleController
{
    public function index(): void
    {
        // Code here
    }
}
```

**Run code sniffer:**
```bash
composer cs-check
composer cs-fix
```

### JavaScript

Follow **Airbnb JavaScript Style Guide**.

```javascript
// Good
const getUserData = (userId) => {
  return api.get(`/users/${userId}`);
};

// Bad
function getUserData(userId) {
  return api.get('/users/' + userId)
}
```

**Run linter:**
```bash
npm run lint
npm run lint:fix
```

### Database

- Use snake_case for table and column names
- Always use prepared statements
- Add indexes for frequently queried columns
- Use transactions for multiple related operations

### Naming Conventions

- **Classes**: PascalCase (`UserController`, `BansosModel`)
- **Methods**: camelCase (`getUserData`, `createUsulan`)
- **Variables**: camelCase (`$userData`, `$usulanId`)
- **Constants**: UPPER_SNAKE_CASE (`MAX_FILE_SIZE`, `API_VERSION`)
- **Database Tables**: snake_case (`usulan_bantuan`, `desa_info`)

---

## Commit Guidelines

We follow **Conventional Commits** specification.

### Format

```
<type>(<scope>): <subject>

<body>

<footer>
```

### Types

- **feat**: New feature
- **fix**: Bug fix
- **docs**: Documentation changes
- **style**: Code style changes (formatting, etc.)
- **refactor**: Code refactoring
- **perf**: Performance improvements
- **test**: Adding or updating tests
- **chore**: Maintenance tasks

### Examples

```bash
feat(api): add endpoint for usulan approval

Add new API endpoint to approve usulan bantuan.
Includes validation and notification to user.

Closes #123
```

```bash
fix(upload): resolve file compression issue

Fix bug where large images were not being compressed properly.
Updated compression library and added better error handling.

Fixes #456
```

---

## Pull Request Process

### Before Submitting

- [ ] Code follows project coding standards
- [ ] All tests pass
- [ ] New tests added for new features
- [ ] Documentation updated
- [ ] Commit messages follow guidelines
- [ ] No merge conflicts
- [ ] Branch is up to date with main

### PR Template

```markdown
## Description
Brief description of changes

## Type of Change
- [ ] Bug fix
- [ ] New feature
- [ ] Breaking change
- [ ] Documentation update

## Testing
Describe how you tested your changes

## Screenshots (if applicable)
Add screenshots here

## Checklist
- [ ] Code follows coding standards
- [ ] Tests pass
- [ ] Documentation updated
```

### Review Process

1. Automated checks must pass
2. At least one maintainer review required
3. All comments must be resolved
4. Squash and merge when approved

---

## Testing

### Running Tests

```bash
# PHP Unit Tests
composer test

# JavaScript Tests
npm test

# All Tests
composer test && npm test
```

### Writing Tests

**PHP Example:**
```php
<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class UsulanTest extends TestCase
{
    public function testCreateUsulan()
    {
        // Test code
        $this->assertTrue(true);
    }
}
```

**JavaScript Example:**
```javascript
describe('API Client', () => {
  it('should fetch user data', async () => {
    const data = await api.getUser(1);
    expect(data).toBeDefined();
  });
});
```

---

## Documentation

### Code Comments

```php
/**
 * Create new usulan bantuan
 *
 * @param array $data Usulan data
 * @return int Usulan ID
 * @throws ValidationException
 */
public function createUsulan(array $data): int
{
    // Implementation
}
```

### API Documentation

Update `docs/api.md` when adding/modifying API endpoints.

### README Updates

Keep README.md up to date with:
- New features
- Configuration changes
- Installation steps
- Usage examples

---

## Project Structure

```
cms-bansos-desa/
├── api/              # REST API
├── android/          # Android app
├── config/           # Configuration files
├── database/         # Database schemas
├── docs/             # Documentation
├── install/          # Installation wizard
├── web/              # Web CMS
│   ├── assets/       # CSS, JS, images
│   ├── controllers/  # Controllers
│   ├── models/       # Models
│   ├── views/        # Views
│   └── helpers/      # Helper functions
├── cli/              # CLI scripts
├── tests/            # Tests
└── tools/            # Development tools
```

---

## Getting Help

- **Documentation**: [docs.desabansos.id](https://docs.desabansos.id)
- **Discord**: [Join our community](https://discord.gg/bansos-desa)
- **Email**: dev@desabansos.id
- **Issues**: [GitHub Issues](https://github.com/yourusername/cms-bansos-desa/issues)

---

## Recognition

Contributors will be recognized in:
- README.md
- CHANGELOG.md
- Project website

---

## License

By contributing, you agree that your contributions will be licensed under the MIT License.

---

Thank you for contributing! 🎉
