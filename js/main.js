document.addEventListener("DOMContentLoaded", function() {
  const fileInput = document.getElementById("imageInput");
  if (fileInput) {
    fileInput.addEventListener("change", function() {
      if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
          let preview = document.querySelector("#previewImg");
          if (!preview) {
            preview = document.createElement("img");
            preview.id = "previewImg";
            preview.className = "img-fluid mt-2 border";
            fileInput.parentNode.appendChild(preview);
          }
          preview.src = e.target.result;
        };
        reader.readAsDataURL(this.files[0]);
      }
    });
  }
});
