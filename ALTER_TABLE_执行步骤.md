# 图片字段长度修复 - 正式服务器执行步骤

## 背景
正式服务器 MySQL 开启严格模式，`cms_article.litpic` 和 `cms_page.litpic` 的 `char(100)` 无法容纳超过 100 字符的图片路径，导致上传时报 SQLSTATE[22001] 数据截断错误。

## 执行前检查（确认当前字段定义）

```sql
SHOW CREATE TABLE cms_article\G
SHOW CREATE TABLE cms_page\G
```

确认输出中 `litpic` 字段当前为 `char(100)`。

## 执行 ALTER TABLE

```sql
ALTER TABLE `cms_article` MODIFY COLUMN `litpic` VARCHAR(255) DEFAULT '' COMMENT '缩略图';
ALTER TABLE `cms_page` MODIFY COLUMN `litpic` VARCHAR(255) DEFAULT '' COMMENT '缩略图';
```

## 验证修改结果

```sql
SHOW CREATE TABLE cms_article\G
SHOW CREATE TABLE cms_page\G
```

确认 `litpic` 字段已变为 `varchar(255)`。

## 快速验证（可选）

插入一条超过 100 字符的测试数据确认不再报错：

```sql
-- 测试插入（执行后可删除）
INSERT INTO cms_article (cid, title, litpic, created_at) 
VALUES (1, 'test_path_length', CONCAT(REPEAT('a', 120), '.jpg'), NOW());

-- 如果成功，删除测试数据
DELETE FROM cms_article WHERE title = 'test_path_length';
```

## 回滚方案（如需恢复）

```sql
ALTER TABLE `cms_article` MODIFY COLUMN `litpic` CHAR(100) DEFAULT '' COMMENT '缩略图';
ALTER TABLE `cms_page` MODIFY COLUMN `litpic` CHAR(100) DEFAULT '' COMMENT '缩略图';
```

---

**注意：** 代码中的 `substr($data['litpic'], 0, 255)` 兜底逻辑已同步修改，与 VARCHAR(255) 保持一致。
