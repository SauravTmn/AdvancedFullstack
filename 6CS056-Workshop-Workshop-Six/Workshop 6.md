# **Workshop 6: Styling a Laravel Application with Tailwind CSS** 

## **Objective** 

In this workshop, you will integrate Tailwind CSS into the existing Training Institute Management System and use utility classes to style its Blade views. 

The application already contains its Laravel functionality, Blade components, routes, forms, and JavaScript 

interactions. Your task is to improve the application's appearance without changing how it works. 

By the end of this workshop, you should be able to: 

- Integrate Tailwind CSS into a Laravel project. 

- Use Tailwind utility classes to style Blade templates. 

- Apply a mobile-first approach to responsive design. 

- Create consistent navigation, forms, buttons, tables, and alerts. 

- Use responsive utility variants to adapt layouts to larger screens. 

## **Starting point** 

Create and work on the `Workshop6` branch. 

Ensure previous weeks work is done, if any thing is pending make sure to commit the changes before changing the branches. 

```
git checkout -b Workshop6
```

_Run the migrations and seeders if required._ 

The project already includes Tailwind CSS v4 and its Vite integration in `package.json` and `vite.config.js` . 

The existing `resources/css/app.css` contains traditional CSS rules. You will replace these rules with Tailwind CSS and style the application using utility classes. 

Check that Node.js and npm are available: 

```
node -v
npm -v
```

Install the frontend dependencies: 

```
npm install
```

1 / 13 

## **Understanding the mobile-first approach** 

Tailwind CSS follows a mobile-first responsive design approach. 

This means you should first create a layout suitable for smaller screens and then progressively enhance it for larger screens. 

Tailwind uses responsive prefixes to apply styles at specific minimum screen widths. 

|**Prefix**|**Minimum screen width**|
|---|---|
|No prefix|All screen sizes|
|`sm:`|640px|
|`md:`|768px|
|`lg:`|1024px|
|`xl:`|1280px|



For example: 

```
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
```

```
</div>
```

This creates: 

- One column on smaller screens. 

- Two columns on medium screens. 

- Three columns on larger screens. 

**Remember:** Unprefixed classes apply to mobile by default. The `md:` prefix does not mean mobile; it means 

medium screens and above. 

Throughout this workshop, always follow this sequence: 

1. Design for mobile screens first. 

2. Improve the layout for medium screens. 

3. Add further adjustments for larger screens where necessary. 

## **Task 1: Configure Tailwind CSS** 

### **1.1 Configure the CSS entry point** 

2 / 13 

Open: 

```
resources/css/app.css
```

Remove the existing CSS rules and replace them with: 

```
@import "tailwindcss";
```

```
@source
```

```
'../../vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php';
@source '../../storage/framework/views/*.php';
```

The `@import` statement loads Tailwind CSS. 

The `@source` statements tell Tailwind to scan Laravel's pagination templates and compiled Blade views for utility classes. 

Tailwind CSS v4 automatically detects application source files, so you do not need to create a 

`tailwind.config.js` file for this workshop. 

### **1.2 Include the assets in the layout** 

Open: 

```
resources/views/components/layouts/app.blade.php
```

Inside the `<head>` element, add: 

```
@vite(['resources/css/app.css', 'resources/js/app.js'])
```

This tells Laravel to load the CSS and JavaScript entry points through Vite. 

### **1.3 Run the development servers** 

In one terminal, run: 

```
npm run dev
```

Keep this process running. 

In another terminal, start Laravel: 

```
php artisan serve
```

Open the application in your browser. 

The application should now load without the previous CSS styling. This is expected because you removed the 

3 / 13 

traditional CSS rules. 

### **1.4 Verify Tailwind CSS** 

Temporarily add the following heading inside a Blade view: 

```
<h1 class="text-3xl font-bold text-blue-600">
    Tailwind CSS is working!
</h1>
```

Refresh the browser and check whether the heading appears large, bold, and blue. 

Remove the temporary heading after verification. 

## **Task 2: Style the shared application layout** 

Start by styling the shared layout so that every page follows a consistent structure. 

Open: 

```
resources/views/components/layouts/app.blade.php
```

Update the page structure using Tailwind utility classes. 

### **Requirements** 

Set a light background color for the application. 

Make the page occupy at least the full viewport height. 

- Use a vertical flex layout. 

- Allow the main content area to expand and occupy the available space. 

- Centre the main content horizontally. 

- Add suitable padding around the content. 

- Restrict the maximum content width on larger screens. 

Use a mobile-first approach. 

For example, start with full-width content and suitable horizontal padding on mobile. Introduce a maximum width and larger spacing at wider breakpoints. 

Useful utilities: 

```
min-h-screen
```

- `flex` , `flex-col` 

- `flex-1` 

- `bg-gray-50` 

4 / 13 

```
mx-auto
```

```
max-w-*
```

- `px-*` , `py-*` 

**Expected result:** All pages should share the same background, content width, spacing, and overall structure. 

Do not remove the existing Blade components or the `{{ $slot }}` placeholder. 

## **Task 3: Style the navigation bar and footer** 

### **3.1 Navigation bar** 

Open: 

```
resources/views/components/navbar.blade.php
```

Style the navigation bar using Tailwind utility classes. 

### **Requirements** 

Use a dark background with light text. 

- Display the application name prominently. 

- Add appropriate spacing around navigation items. 

- Provide a visible hover state for links. 

- Highlight the currently active page. 

Style the logout button consistently with the navigation links. 

#### Apply mobile-first styling: 

On mobile, arrange the brand and navigation links in a vertically stacked layout if necessary. 

On medium screens and above, display the brand and navigation items horizontally. 

Ensure the navigation does not overflow the screen. 

#### Useful utilities: 

`flex` , `flex-col` , `md:flex-row` 

- `items-center` , `justify-between` 

- `gap-*` 

`bg-gray-900` , `text-white` 

- `px-*` , `py-*` 

```
hover:bg-*
```

- `rounded-*` 

5 / 13 

Preserve the existing: 

- `@guest` and `@auth` directives. 

- Route links. 

- `request()->routeIs()` conditions. 

- Logout form. 

Do not modify the existing navigation logic. 

### **3.2 Footer** 

Open: 

```
resources/views/components/footer.blade.php
```

Style the footer with: 

- A light background. 

- A subtle top border. 

- Muted text. 

- Consistent padding. 

- Centre-aligned content. 

Ensure the footer remains at the bottom when the page contains little content. 

## **Task 4: Create consistent buttons and alerts** 

### **4.1 Alerts** 

#### Open: 

```
resources/views/components/alert.blade.php
```

Style the alert component with: 

- Padding. 

- Rounded corners. 

- A subtle border. 

- A green background. 

- Green text. 

Preserve the existing session check and message output. 

### **4.2 Buttons** 

6 / 13 

The application currently uses the `btn` CSS class in some views. 

Since you removed the previous CSS, these buttons will no longer have their original appearance. 

Find the buttons throughout the application and replace the old `btn` class with suitable Tailwind utilities. 

Create a consistent primary button style using: 

- Blue background. 

- White text. 

- Horizontal and vertical padding. 

- Rounded corners. 

- Pointer cursor. 

- Darker background on hover. 

Also provide a different appearance for secondary actions such as Cancel and Back. 

Apply appropriate spacing so that buttons remain easy to use on mobile screens. 

**Important:** Do not change button types, form actions, route names, JavaScript-related IDs, or data attributes. 

## **Task 5: Style forms and validation messages** 

The application uses reusable Blade components for form inputs. Styling these components will improve the appearance of multiple pages. 

### **5.1 Text inputs** 

Open: 

```
resources/views/components/form-input.blade.php
```

Style the labels and inputs. 

Requirements: 

- Display labels above their inputs. 

- Make inputs occupy the available width. 

- Add a border and rounded corners. 

- Use a white background. 

- Add suitable padding. 

- Provide a visible focus state. 

- Display validation messages below the relevant input in red. 

Useful utilities: 

7 / 13 

- `block` , `w-full` 

- `mb-*` , `mt-*` 

- `border` , `border-gray-300` 

- `rounded-md` 

- `px-*` , `py-*` 

- `focus:border-blue-500` 

- `focus:ring-2` 

- `text-sm` , `text-red-600` 

Preserve the existing component properties, input attributes, old input values, and `@error` directive. 

### **5.2 Select and textarea components** 

Apply similar styling to the following components: 

- `resources/views/components/form-select.blade.php` 

- `resources/views/components/form-textarea.blade.php` 

Ensure that select elements and textareas have the same visual appearance as text inputs. 

Preserve their existing component behaviour and attributes. 

### **5.3 Form pages** 

Open the create and edit views for courses and students: 

- `resources/views/courses/create.blade.php` 

- `resources/views/courses/edit.blade.php` 

- `resources/views/students/create.blade.php` 

- `resources/views/students/edit.blade.php` 

Arrange each form inside a white panel. 

Requirements: 

- Use a full-width panel on mobile. 

- Add a maximum width on larger screens. 

- Add padding, a border, rounded corners, and a subtle shadow. 

- Use a clear page heading. 

- Maintain consistent vertical spacing between fields. 

- Ensure buttons fit comfortably on smaller screens. 

Test both valid and invalid form submissions to confirm that validation messages still appear. 

8 / 13 

## **Task 6: Style course and student listings** 

The listing views are: 

```
resources/views/courses/list.blade.php
```

```
resources/views/students/list.blade.php
```

Update both pages to provide a consistent listing interface. 

### **Requirements** 

1. Display the page title and a short description. 

2. Make the primary action (Add Course or Add Student) easy to identify. 

3. Place the listing inside a white panel. 

4. Style table headings with a muted background. 

5. Add suitable padding to table cells. 

6. Use subtle borders between rows. 

7. Add a hover background to table rows. 

8. Style action links and buttons consistently. 

### **Mobile-first requirements** 

Tables can be difficult to display on narrow screens. 

Instead of forcing the entire table to fit the mobile viewport: 

- Allow the table container to scroll horizontally. 

- Keep table content readable. 

Prevent action buttons and important table values from wrapping unnecessarily where appropriate. 

- Use a wider table when necessary. 

For example: 

```
<div class="overflow-x-auto">
    <table class="w-full min-w-[600px]">
        ...
    </table>
</div>
```

Useful utilities: 

```
overflow-x-auto
```

9 / 13 

- `w-full` , `min-w-*` 

- `border-b` 

- `text-left` , `text-sm` 

- `font-medium` , `font-semibold` 

- `whitespace-nowrap` 

```
hover:bg-gray-50
```

Do not remove or modify the existing Blade loops, links, forms, pagination, IDs, or data attributes. 

## **Task 7: Style detail pages** 

Open the detail views: 

- `resources/views/courses/detail.blade.php` 

```
resources/views/students/detail.blade.php
```

Present the record information in a clear and consistent layout. 

### **Requirements** 

1. Add a page heading. 

2. Display the record information inside a white card. 

3. Use muted colors for field labels. 

4. Make important values more prominent. 

5. Add suitable spacing between information fields. 

6. Style Back, Edit, and other available actions consistently. 

### **Mobile-first layout** 

Start with a single-column layout. 

On medium screens and above, arrange related information into two columns. 

For example: 

```
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    ...
</div>
```

Useful utilities: 

```
grid
```

```
grid-cols-1
```

10 / 13 

- `md:grid-cols-2` 

- `gap-*` 

- `rounded-lg` 

- `border` 

- `shadow-sm` 

- `text-gray-500` 

- `text-gray-900` 

## **Task 8: Style authentication pages** 

Open: 

- `resources/views/auth/login.blade.php` 

- `resources/views/auth/register.blade.php` 

Make the login and registration pages visually consistent. 

### **Requirements** 

Centre the form panel within the available page space. 

- Use a white background. 

- Add a border, rounded corners, and subtle shadow. 

- Add suitable padding. 

- Use a clear heading. 

- Ensure inputs and buttons use the styles created earlier. 

- Style the links between Login and Register pages. 

### **Mobile-first layout** 

On mobile, the form should occupy the available width with appropriate spacing from the screen edges. 

On larger screens, restrict the form to a comfortable maximum width. 

For example: 

```
<div class="w-full max-w-md mx-auto">
    ...
</div>
```

Do not change authentication routes, CSRF directives, or form field names. 

11 / 13 

## **Task 9: Review responsive behaviour** 

Review all the pages at different viewport widths. 

Use Tailwind's responsive variants to progressively improve the layout. 

### **Requirements** 

- Ensure the application does not overflow horizontally. 

- Keep navigation items accessible on mobile. 

- Ensure forms fit within the viewport. 

- Use single-column layouts on smaller screens. 

- Introduce multiple columns where appropriate on larger screens. 

- Ensure buttons have sufficient spacing. 

- Allow wide tables to scroll horizontally. 

- Check that text remains readable at all screen sizes. 

Remember to start with unprefixed utility classes and introduce responsive variants only when necessary. 

For example: 

```
<div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
```

- `</div>` 

This creates a vertically stacked layout on mobile and a horizontal layout on medium screens and above. 

## **Task 10: Final testing** 

After styling the application, test the existing functionality. 

### **Responsive design checklist** 

- Check the application at a mobile viewport. 

- Check the application at a tablet viewport. 

- Check the application at a desktop viewport. 

- Verify that navigation works at different widths. 

- Verify that forms fit smaller screens. 

- Verify that tables can scroll horizontally. 

- Check for unwanted horizontal overflow. 

12 / 13 

If a page is not styled, check that the Vite development server is running and that the shared layout includes the `@vite` directive. 

## **Submission** 

Commit your changes and push them to your own repository branch. 

Your submission should include: 

- Tailwind CSS integration. 

- Updated shared Blade components. 

- Updated course, student, and authentication views. 

- Responsive layouts following a mobile-first approach. 

- No unnecessary changes to existing backend functionality. 

Use a meaningful commit message: 

```
git add .
git commit -m "Add Tailwind CSS styling to application"
git push
```

Create a report with screenshots of the responsive application and submit. 

## **References** 

- <u>Tailwind CSS Documentation</u> 

- <u>Tailwind CSS Responsive Design</u> 

- <u>Tailwind CSS Laravel Installation Guide</u> 

- <u>Laravel Vite Documentation</u> 

13 / 13 

