# Wayu（蛙鱼）主题开发说明

Wayu 是基于原项目完整功能迁移的 WordPress 主题，使用 `Wayu\Theme` 命名空间。

## 命名约定

- PHP 函数与 Ajax action 使用 `wy_` 前缀。
- 缓存常量使用 `WYC_` 前缀。
- CSS 类名、CSS 自定义属性及 JS 事件命名空间使用 `wy` 前缀。
- 主题常量、选项名和文本域分别为 `WAYU`、`wayu_options`、`wayu`。

## 验证

```bash
find . -name '*.php' -not -path './vendor/*' -print0 | xargs -0 -n1 php -l
for test in tests/*.test.php; do php "$test"; done
npm run build
```
