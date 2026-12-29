import { registerDialog } from './components/dialog.js';
import { registerDropdown } from './components/dropdown.js';
import { registerContextMenu } from './components/context-menu.js';
import { registerSelect } from './components/select.js';
import { registerPopover } from './components/popover.js';
import { registerTooltip } from './components/tooltip.js';
import { registerTabs } from './components/tabs.js';
import { registerAccordion } from './components/accordion.js';
import { registerToggle } from './components/toggle.js';
import { registerToggleGroup } from './components/toggle-group.js';
import { registerCollapsible } from './components/collapsible.js';
import { registerAvatar } from './components/avatar.js';
import { registerRadioGroup } from './components/radio-group.js';
import { registerCheckbox } from './components/checkbox.js';
import { registerSwitch } from './components/switch.js';
import { registerSlider } from './components/slider.js';
import { registerSidebar } from './components/sidebar.js';
import { registerDrawer } from './components/drawer.js';
import { registerCalendar } from './components/calendar.js';
import { registerDatePicker } from './components/date-picker.js';
import { registerDateTimePicker } from './components/date-time-picker.js';
import { registerTimePicker } from './components/time-picker.js';
import { registerCommand } from './components/command.js';
import { registerCombobox } from './components/combobox.js';
import { registerInputOtp } from './components/input-otp.js';
import { registerMenubar } from './components/menubar.js';
import { registerNavigationMenu } from './components/navigation-menu.js';
import { registerResizable } from './components/resizable.js';
import { registerSonner } from './components/sonner.js';
import { registerInputGroup } from './components/input-group.js';
import { registerHoverCard } from './components/hover-card.js';
import { registerCarousel } from './components/carousel.js';
import { registerScrollArea, setupScrollArea } from './components/scroll-area.js';
import { registerCodeBlock } from './components/code-block.js';
import { registerMessageScroller } from './components/message-scroller.js';
import { registerAttachmentGroup } from './components/attachment-group.js';
import { registerQuestionnaire } from './components/questionnaire.js';
import { registerChart } from './components/chart.js';
import { registerProgress } from './components/progress.js';
import { registerAlert } from './components/alert.js';

const installed = new WeakSet();

// Register all Weblegko UI Alpine components once.
export function install(Alpine) {
  if (!Alpine || installed.has(Alpine)) return;
  installed.add(Alpine);
  registerDialog(Alpine);
  registerDropdown(Alpine);
  registerContextMenu(Alpine);
  registerSelect(Alpine);
  registerPopover(Alpine);
  registerTooltip(Alpine);
  registerTabs(Alpine);
  registerAccordion(Alpine);
  registerToggle(Alpine);
  registerToggleGroup(Alpine);
  registerCollapsible(Alpine);
  registerAvatar(Alpine);
  registerRadioGroup(Alpine);
  registerCheckbox(Alpine);
  registerSwitch(Alpine);
  registerSlider(Alpine);
  registerSidebar(Alpine);
  registerDrawer(Alpine);
  registerCalendar(Alpine);
  registerDatePicker(Alpine);
  registerDateTimePicker(Alpine);
  registerTimePicker(Alpine);
  registerCommand(Alpine);
  registerCombobox(Alpine);
  registerInputOtp(Alpine);
  registerMenubar(Alpine);
  registerNavigationMenu(Alpine);
  registerResizable(Alpine);
  registerSonner(Alpine);
  registerInputGroup(Alpine);
  registerHoverCard(Alpine);
  registerCarousel(Alpine);
  registerScrollArea(Alpine);
  if (typeof window !== 'undefined') window.setupScrollArea = setupScrollArea;
  registerCodeBlock(Alpine);
  registerMessageScroller(Alpine);
  registerAttachmentGroup(Alpine);
  registerQuestionnaire(Alpine);
  registerChart(Alpine);
  registerProgress(Alpine);
  registerAlert(Alpine);
}

if (typeof window !== 'undefined') {
  const boot = () => { if (window.Alpine) install(window.Alpine); };
  if (window.Alpine) boot();
  else document.addEventListener('alpine:init', boot);
}

export default install;
