import Alpine from 'alpinejs';
import registerSubmitFeedback from './ui/submit-feedback';
import registerPageEffects from './ui/page-effects';

window.Alpine = Alpine;

Alpine.start();
registerSubmitFeedback();
registerPageEffects();
