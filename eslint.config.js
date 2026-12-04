import pluginVue from 'eslint-plugin-vue';

export default [
    { ignores: ['public/**', 'vendor/**', 'node_modules/**', 'storage/**'] },
    ...pluginVue.configs['flat/recommended'],
    {
        files: ['resources/js/**/*.{js,vue}'],
        rules: {
            'vue/multi-word-component-names': 'off',
            'vue/max-attributes-per-line': 'off',
            'vue/singleline-html-element-content-newline': 'off',
            'vue/html-self-closing': 'off',
            'vue/html-indent': 'off',
            'vue/html-closing-bracket-newline': 'off',
            'vue/first-attribute-linebreak': 'off',
            'vue/require-default-prop': 'off',
        },
    },
];
