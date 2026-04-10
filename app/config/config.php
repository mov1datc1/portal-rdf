<?php

declare(strict_types=1);

const APP_NAME = 'Portal de Alumnos - Les Rois Du Français';
const APP_URL = 'http://localhost/portal-rdf/public';
const TIMEZONE = 'America/Mexico_City';

const DB_HOST = '127.0.0.1';
const DB_PORT = '3306';
const DB_NAME = 'portal_rdf';
const DB_USER = 'root';
const DB_PASS = '';

const SESSION_NAME = 'portal_rdf_session';
const RESET_TOKEN_EXPIRY_MINUTES = 60;

date_default_timezone_set(TIMEZONE);
