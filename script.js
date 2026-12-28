$('select').on('change', function () {
  $('#note').text(this.value ? 'Selected workshop • ' + this.value : '');
});
