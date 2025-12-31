let data;

fetch('load_address.php')
.then(res => res.json())
.then(json => {
  data = json;
  const city = document.getElementById('city');
  city.innerHTML = '<option>Chọn tỉnh</option>';

  Object.keys(data).forEach(c => {
    city.innerHTML += `<option>${c}</option>`;
  });
});

document.getElementById('city').onchange = e => {
  const district = document.getElementById('district');
  district.innerHTML = '<option>Chọn quận/huyện</option>';

  Object.keys(data[e.target.value]).forEach(d => {
    district.innerHTML += `<option>${d}</option>`;
  });
};

document.getElementById('district').onchange = e => {
  const city = document.getElementById('city').value;
  const ward = document.getElementById('ward');
  ward.innerHTML = '<option>Chọn phường/xã</option>';

  data[city][e.target.value].forEach(w => {
    ward.innerHTML += `<option>${w}</option>`;
  });
};
