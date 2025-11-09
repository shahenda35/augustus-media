# Contributing to Augustus Media

Thank you for your interest in contributing to Augustus Media! This document provides guidelines and instructions for contributing to the project.

## 🤝 How to Contribute

### Reporting Issues
- Use the GitHub issue tracker
- Describe the bug clearly with steps to reproduce
- Include screenshots if applicable
- Mention your environment (OS, browser, PHP/Node version)

### Feature Requests
- Open an issue with the "enhancement" label
- Describe the feature and its use case
- Explain why it would be valuable

### Code Contributions

1. **Fork the repository**
2. **Create a feature branch**
   ```bash
   git checkout -b feature/your-feature-name
   ```
3. **Make your changes**
4. **Test your changes**
5. **Commit with clear messages**
   ```bash
   git commit -m "Add: user profile image upload functionality"
   ```
6. **Push to your fork**
7. **Submit a Pull Request**

## 🧪 Development Setup

### Prerequisites
- PHP 8.2+
- Node.js 18+
- MySQL 8.0+
- Docker (optional)

### Local Development
```bash
# Clone your fork
git clone https://github.com/yourusername/augustus-media.git
cd augustus-media

# Backend setup
cd augustus-media-backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed

# Frontend setup
cd ../augustus-media-frontend
npm install
npm run dev
```

### Docker Development
```bash
docker-compose up -d
docker-compose exec backend php artisan migrate:fresh --seed
```

## 📝 Coding Standards

### Backend (Laravel/PHP)
- Follow PSR-12 coding standards
- Use Laravel conventions
- Write meaningful variable and method names
- Add PHPDoc comments for complex methods
- Use type hints where appropriate

### Frontend (Vue.js)
- Follow Vue.js style guide
- Use composition API for new components
- Write meaningful component and variable names
- Use TypeScript where beneficial
- Follow ESLint configuration

### General Guidelines
- Write clean, readable code
- Keep functions small and focused
- Use meaningful commit messages
- Add tests for new features
- Update documentation when needed

## 🧪 Testing

### Backend Tests
```bash
cd augustus-media-backend
php artisan test
```

### Frontend Tests
```bash
cd augustus-media-frontend
npm run test
```

### Feature Testing
- Test all CRUD operations
- Verify authentication flows
- Check responsive design
- Test file uploads
- Validate form submissions

## 📋 Pull Request Guidelines

### Before Submitting
- [ ] Tests pass locally
- [ ] Code follows style guidelines
- [ ] Documentation updated if needed
- [ ] No merge conflicts
- [ ] Feature branch is up to date

### PR Description Template
```markdown
## Description
Brief description of what this PR does.

## Type of Change
- [ ] Bug fix
- [ ] New feature
- [ ] Breaking change
- [ ] Documentation update

## Testing
- [ ] Unit tests pass
- [ ] Integration tests pass
- [ ] Manual testing completed

## Screenshots (if applicable)
Add screenshots for UI changes.

## Checklist
- [ ] Code follows style guidelines
- [ ] Self-review completed
- [ ] Documentation updated
- [ ] Tests added/updated
```

## 🚀 Release Process

### Version Numbering
We follow semantic versioning (SemVer):
- MAJOR.MINOR.PATCH
- MAJOR: Breaking changes
- MINOR: New features, backward compatible
- PATCH: Bug fixes, backward compatible

### Release Checklist
- [ ] All tests pass
- [ ] Documentation updated
- [ ] Version numbers updated
- [ ] Changelog updated
- [ ] Security review completed

## 🔐 Security

### Reporting Vulnerabilities
- **DO NOT** open public issues for security vulnerabilities
- Email security concerns to: security@augustus-media.com
- Include detailed information about the vulnerability

### Security Guidelines
- Never commit sensitive data
- Use environment variables for configuration
- Validate all user inputs
- Implement proper authentication/authorization
- Follow OWASP security guidelines

## 📞 Getting Help

- GitHub Discussions for general questions
- GitHub Issues for bugs and feature requests
- Documentation in the /docs folder
- Code comments for implementation details

## 🙏 Recognition

Contributors will be acknowledged in:
- README.md contributors section
- Release notes
- Project documentation

Thank you for contributing to Augustus Media! 🎉