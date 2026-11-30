<div class="card">

    <h2>Category Information</h2>

    <div class="form-group">

        <label>Name <span class="required">*</span></label>

        <input
            id="name"
            type="text"
            name="name"
            required
            value="{{ old('name', $category->name ?? '') }}">

    </div>


    <div class="form-group">

        <label>Description</label>

        <textarea
            rows="6"
            name="description">{{ old('description', $category->description ?? '') }}</textarea>

    </div>

</div>


<div style="margin-top:25px">

    <button
        class="btn-success"
        type="submit">

        Save Category

    </button>

</div>

<script>

const name=document.getElementById('name');

const slug=document.getElementById('slug');

name.addEventListener('keyup',()=>{

    if(slug.value===''){

        slug.value=name.value
            .toLowerCase()
            .trim()
            .replace(/[^\w\s-]/g,'')
            .replace(/\s+/g,'-');

    }

});

</script>