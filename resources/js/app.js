import './bootstrap';
import './components';
import './admin-create-dialogs';
import './exam-room';
import Alpine from 'alpinejs';
import { initializeEcho } from './echo';

window.Alpine = Alpine;
Alpine.start();
initializeEcho();
