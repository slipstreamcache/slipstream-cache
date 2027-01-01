// Modified for Slipstream Cache on 2027-01-01: vendor service modules removed from the bundle (see the end of the file).
// Add greensock lib for animations
import '../lib/greensock/TweenLite.min.js';
import '../lib/greensock/TimelineLite.min.js';
import '../lib/greensock/easing/EasePack.min.js';
import '../lib/greensock/plugins/CSSPlugin.min.js';
import '../lib/greensock/plugins/ScrollToPlugin.min.js';

// Add scripts
import '../global/cdn-driver.js';
import '../global/pageManager.js';
import '../global/main.js';
import '../global/fields.js';
import '../global/ajax.js';
import '../global/countdown.js';
import '../global/sidebar.js'

// Slipstream Cache (2027-01-01): the modules that talk to the vendor's services are no longer bundled:
// beacon.js (help widget), wap.js (support chat), recommendations-widget.js, rocketcdn.js,
// rocketcdn-subscription-polling.js and mixpanel.js (usage tracking).
