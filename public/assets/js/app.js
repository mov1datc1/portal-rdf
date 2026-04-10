(() => {
  const sidebar = document.getElementById('sidebar');
  const toggle = document.getElementById('toggleSidebar');
  const toggleDesktop = document.getElementById('toggleSidebarDesktop');

  if (toggle) {
    toggle.addEventListener('click', () => sidebar?.classList.toggle('open'));
  }

  if (toggleDesktop) {
    toggleDesktop.addEventListener('click', () => {
      sidebar?.classList.toggle('collapsed');
      document.querySelector('.app-main')?.classList.toggle('expanded');
    });
  }

  const chatbotToggle = document.getElementById('chatbotToggle');
  const chatbotPanel = document.getElementById('chatbotPanel');
  chatbotToggle?.addEventListener('click', () => chatbotPanel?.classList.toggle('open'));
})();
