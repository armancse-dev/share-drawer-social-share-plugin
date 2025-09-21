# Share Drawer

A lightweight WordPress plugin that adds a **slide-in social share drawer** to your site.  
Use the `[share_drawer]` shortcode anywhere in posts, pages, or Divi modules to display a **"🔗 Share" button**.  
When clicked, a drawer slides in from the right with social share options (Facebook, X/Twitter, LinkedIn, WhatsApp, and Email).

---

## Features
- 📌 Simple shortcode `[share_drawer]`  
- 🎨 Styled share drawer inspired by Sage Journals’ share panel  
- 🔗 Supports Facebook, Twitter (X), LinkedIn, WhatsApp, and Email  
- 📱 Responsive design – drawer adapts to mobile screens  
- 🛠 Works with any WordPress theme (tested on Divi)

---

## Installation
1. Download or clone this repository into your WordPress plugins directory:  
   ```
   wp-content/plugins/share-drawer
   ```
2. Ensure the main file is located at:  
   ```
   wp-content/plugins/share-drawer/share-drawer.php
   ```
3. Activate the plugin via **WordPress Admin → Plugins**.  
4. Add the shortcode where you want the share button to appear:  
   ```html
   [share_drawer]
   ```

---

## Usage

- Place the shortcode inside post/page content:
  ```html
  [share_drawer]
  ```
- Or add it inside a Divi Code Module or widget area.

**Optional attributes:**
```html
[share_drawer label="Share this article" class="my-custom-class"]
```
- `label` → Custom button text (default: `🔗 Share`)  
- `class` → Extra CSS class for styling the button  

---

## Screenshots

1. **Closed state** – Only the "Share" button is visible.  
2. **Opened state** – Drawer slides in from the right with share options.

---

## Development Notes
- Drawer HTML, CSS, and JS are injected in `wp_footer`.  
- Social share URLs are dynamically built using the current post permalink and title.  
- Tested in WordPress 6.x with Divi theme.  

---

## Changelog
### 1.3
- Converted to class-based plugin to prevent redeclaration errors
- Improved styles for closer match to Sage Journals share drawer
- Added accessibility attributes (`role="dialog"`, `aria-hidden`)

### 1.0
- Initial release with basic shortcode and drawer functionality

---

## License
GPLv2 or later. Free to use, modify, and distribute.

---

## Author
Developed by **Arman**
