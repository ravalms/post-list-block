# PLB Post List Block

A custom Gutenberg block that displays a list of posts with support for filtering by **Event Date** and **Difficulty Level**. 
The block works in both the editor and front-end and uses server-side rendering for accurate output.

---

## Features

- Gutenberg block: **Post List Custom**
- Displays:
  - Post Title
  - Excerpt
  - **Event Date** (ACF Date Picker)
  - **Difficulty Level** (ACF Select)
- Filtering options:
  - **Event Date Range** (Start & End Date – Calendar Picker)
  - **Difficulty Level** (Dropdown)
- Uses **server-side rendering** for consistent front-end results
- Ready to work with **ACF custom fields**

---

## Installation

1. Upload the plugin folder to:
   ```
   wp-content/plugins/
   ```
2. Activate **PLB Post List Block** in **Plugins → Installed Plugins**.
3. Activate the **Advanced Custom Fields (ACF)** plugin.

---

## Required ACF Fields

This block requires two ACF fields assigned to Posts:

### 1. `event_date`
- Field Type: **Date Picker**
- Return Format: any (plugin supports formatted values)

### 2. `difficulty_level`
- Field Type: **Select**
- Example Choices:
  ```
  easy : Easy
  medium : Medium
  hard : Hard
  ```

### Importing ACF Fields
You will find an ACF export file included with the plugin:
```
acf-fields-export.json
```

To import:
- Go to **Custom Fields → Tools → Import**
- Choose the JSON file and import it  
This will automatically create both required fields.

---

## How to Use the Block

1. Edit a page/post in the Block Editor.
2. Add → **Post List Custom** block.
3. In the right sidebar:
   - Choose number of posts
   - Select **Event Start Date** (Calendar)
   - Select **Event End Date** (Calendar)
   - Choose **Difficulty Level**
4. The editor preview updates instantly.
5. The front-end list reflects your filters dynamically.


---

## Support

If the block displays no posts:
- Check if posts have both ACF fields filled
- Reset filters to "All"
- Verify ACF is active
