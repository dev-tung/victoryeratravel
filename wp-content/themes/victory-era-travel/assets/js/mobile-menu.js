(function () {
  const groups = document.querySelectorAll('.mobile-panel details');

  groups.forEach((group) => {
    group.addEventListener('toggle', () => {
      if (!group.open) return;

      groups.forEach((otherGroup) => {
        if (otherGroup !== group) otherGroup.open = false;
      });
    });
  });
})();
