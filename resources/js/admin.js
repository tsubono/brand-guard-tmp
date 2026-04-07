/**
 * 管理画面: Gentelella 2.x のテーマ（SCSS）＋サイドバー挙動
 * npm パッケージには dist の CSS が無いため Vite で main.scss をバンドルする。
 */
import $ from 'gentelella/src/jquery-setup.js';

window.jQuery = window.$ = $;
globalThis.jQuery = globalThis.$ = $;

import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;
globalThis.bootstrap = bootstrap;

import 'gentelella/src/main.scss';
import '../css/admin-brandguard.scss';
import 'gentelella/src/js/sidebar.js';
