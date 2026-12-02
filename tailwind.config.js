// Compiled CSS for the site: run after changing classes in any .php file
//   npx tailwindcss@3.4.16 -i src/tailwind.css -o assets/css/site.css --minify
// then bump ?v= on the stylesheet link in inc/head.php.
module.exports = {
    content: ['./*.php', './inc/**/*.php'],
    theme: {
        extend: {
            colors: {
                // Pulled from the Thrive logo
                grape: { 50: '#F6F0FD', 100: '#EBDDFB', 200: '#D5B8F6', 400: '#9F5BE6', 500: '#8231D9', 600: '#7020C4', 700: '#5A16A0', 800: '#43107A', 900: '#2A0A4D' },
                sunrise: { 100: '#FFEBD3', 300: '#FDBA6B', 400: '#F99E38', 500: '#F28A1C', 600: '#D97008' },
                sun: { 200: '#FFE89A', 300: '#FFD84D', 400: '#FFC61A' },
                ink: '#1E1230',
                cream: '#FFF9F1',
            },
            fontFamily: {
                display: ['Fraunces', 'Georgia', 'serif'],
                sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
            },
            boxShadow: {
                soft: '0 10px 40px -12px rgba(42, 10, 77, 0.18)',
                lift: '0 24px 60px -18px rgba(42, 10, 77, 0.35)',
            },
        },
    },
};
