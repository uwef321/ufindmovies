import './transitions.js';

const modules = import.meta.glob('./features/*.js', { eager: true });

Object.values(modules).forEach((module) => module.default?.());
