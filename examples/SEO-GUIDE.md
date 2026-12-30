# V2.3 企业产品页发布与诊断指南

## 先用两个页面完成离线演练

1. 打开 [产品页离线诊断](audit.html)，点击「载入双语样例」。美国页声明了德语版本，德语页缺少回链。选择第二个标签，在德语页的结束 head 标记前补入下面一行，再点击「更新并检查」。
2. 切回美国页，确认缺少回链的提示消失。补上产品图片的实际 width 和 height，补齐真实的分享资料和结构化数据，逐次复查。
3. 输入同一设备类别和时间范围的 LCP、INP、CLS 第 75 百分位值，点击「更新当前页指标」。空白代表没有数据。用模拟数据 2.5 秒、250 毫秒、0.30 可依次看到良好、需改进、较差。
4. 下载 TXT 交给编辑或开发逐项处理。JSON 保留每页网址、语言、标题、描述、互链、资源计数、输入指标和检查结果，不包含整份源文件。

```html
<link rel="alternate" hreflang="en-US" href="https://example.org/us/vista/">
```

**检查真实页面时**，请先准备公开产品页的完整 UTF-8 HTML 源码。不要使用带登录凭证的页面、预览地址或浏览器改写成本地路径的「完整网页」。填入不带广告参数的公开地址，选择本地文件或粘贴源码，然后添加。对每个市场重复。切换页面前先提交当前修改。最多 20 页，每页 2 MB，刷新或关闭即清空。导出的标题、描述和链接可能包含业务信息，请自行保管。

离线工具只分析提交的静态文本，无法判断 HTTP 状态、响应头、跳转目标、脚本动态插入内容、抓取或索引结果。规则以本项目产品模板为参照，不是一套适用于所有网站的强制规则。没有导入的目标页会保留待验证提示。单语言产品不一定需要地区互链。工具不会执行导入脚本或主动访问原网址。

## WordPress 测试站设置

备份网站后，在隔离测试站替换 [内层插件](wpl-business.zip)，版本 2.3.0。不要把整套知识库作为插件上传。保留原产品、询盘、地区字段和短代码；撤回时恢复旧插件与数据库快照。停用插件会取消 CRM 队列，替换前记录未完成任务，升级后人工复核。已有个性化、整页缓存或多语言插件时，先在副本逐项启用。

### B3 · 产品搜索与分享

- 在产品的「搜索与分享」框填写该市场专用的标题和描述，确认特色图片可公开访问。留空使用站点标题机制和摘要。主题需支持 title-tag 和 wp_head。产品规格、型号与正文都应和实际页面一致。
- 复核单一 canonical、标题与 description，再看 Open Graph、Twitter Card、Product、Organization、WebPage、BreadcrumbList。组织用站点名表示，多个品牌共站时应按实际发布主体改写。WebPage 使用稳定的 @id 连接产品和发布者。正文含 [wpl_breadcrumbs] 时增加面包屑引用。区块构建器动态插入的短代码需单独核对。
- 默认遇到 Yoast、Rank Math、AIOSEO 的识别常量时让出本套 SEO 输出。其他插件可用下方过滤器关闭示例输出。不要同时启用两套标签生成器。缺少真实价格、库存、评价时保持缺省，不能据此承诺产品富媒体展示。

### B5 · 同型号四市场对照

| 市场代码 | 页面界面 | 联系路径示例 |
|---|---|---|
| en-US | 英语 | /us/contact/ |
| en-AU | 英语 | /au/contact/ |
| de-DE | 德语 | /de/kontakt/ |
| pl-PL | 波兰语 | /pl/kontakt/ |

分别创建独立的公开产品，全部填写同一翻译组，如 vista-co02，每个市场只能出现一次。独立编写当地标题、摘要、产品参数和正文，填写当地下载地址。加入 [wpl_regions]、[wpl_specs]、[wpl_breadcrumbs]、[wpl_enquiry] 和 [wpl_tracking]。主题应调用 language_attributes 和 wp_footer。询盘及营销测试另见 [接入指南](INTEGRATION.md)。

- 同组至少两个公开无密码产品才输出双向互链。默认 x-default 使用同组美国页，美国页缺失时不自动选择别的市场。更换分组、撤稿及重复市场后重查每个版本。
- 译本与发布检查框列出待补项目。站点只经营部分地区时，其余地区为可选项。区域切换不会自动重定向访客。表单文案和提交反馈有本地化，商品正文、主题菜单、邮件、隐私政策和插件文案不会自动翻译。
- 检测到 WPML 或 Polylang 时，本例不覆盖 lang 和 hreflang。对照实际站点检查重复的市场选择器、默认市场及缓存。使用 wpl_label 扩展界面词条，wpl_markets 维护市场和路径。

### B6 · 资源加载和缓存

主题未展示特色图时，可以在产品页首屏放置 [wpl_hero]。每次页面渲染最多生成一张高优先级主图。只在确认它是主要视觉资源后使用，避免同时从主题和短代码加载。规格图、产品列表缩略图不应全部设置高优先级。追踪脚本随 [wpl_tracking] 渲染加载；表单脚本随 [wpl_enquiry] 加载。

进入「工具 → 产品目录性能」，按下表分别运行，记录首次填充和两次缓存读取的 SQL 次数、耗时及返回条数。

| 情景 | 系列 | 市场 |
|---|---|---|
| 默认列表 | 留空 | 全部 |
| 仅系列 | decking | 全部 |
| 仅市场 | 留空 | en-US |
| 联合过滤 | decking | en-US |

该工具复用目录查询参数，每次使用独立临时键，结束后删除。首次未命中仅指该临时键，底层数据库或对象缓存可能已经预热。测试在管理员上下文进行，结果不能代替真实访客、CDN 和生产数据库压测。产品不足时先补虚构样本，不要用空结果判断性能增益。若三次条数不同，先核对数据与缓存插件。若未命中持续出现，检查 transient 写入及缓存淘汰。对会员专属、动态定价或个性化结果关闭共享缓存。

以下配置均为独立可选项，只在适用时使用。关闭示例 SEO 不会自动关闭地区链接。目录缓存默认 600 秒，限制在 30 至 3600 秒；更改缓存策略后应清理对应旧缓存或等待其自然到期。

```php
// 仅当其他组件接管对应功能时启用。
add_filter( 'wpl_emit_seo', '__return_false' );
add_filter( 'wpl_emit_alternates', '__return_false' );
add_filter( 'wpl_local_language', '__return_false' );
add_filter( 'wpl_public_cache', '__return_false' );
```

```php
// 以下为自定义默认市场及缓存时长示例。
add_filter( 'wpl_default_market', static function () { return 'en-AU'; } );
add_filter( 'wpl_catalog_ttl', static function () { return 300; } );
```

### 核对资料（访问外部链接需联网）

- [多地区版本与 hreflang](https://developers.google.com/search/docs/specialty/international/localized-versions)
- [Product 结构化数据](https://developers.google.com/search/docs/appearance/structured-data/product-snippet)
- [Web Vitals 指标说明](https://web.dev/articles/vitals)
