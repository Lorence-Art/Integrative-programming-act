$(document).ready(function(){
    // show list of course on first load
    showHomePage();
});

// function to show list of course
function showHomePage(){
    var home_page_html=`
    <main role='main'>
        <!-- Main jumbotron for a primary marketing message or call to action -->
        <div>
            <div class='container'>
                <h1 class="display-3">Hello, Welcome to LDBT Project Management System!</h1>
                <p style="text-align:justify">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Tortor id aliquet lectus proin nibh nisl condimentum id venenatis. In nisl nisi scelerisque eu ultrices vitae auctor. Commodo elit at imperdiet dui accumsan. Est pellentesque elit ullamcorper dignissim cras tincidunt lobortis feugiat. Rhoncus urna neque viverra justo. Cursus sit amet dictum sit amet justo donec enim. Ligula ullamcorper malesuada proin libero. Porttitor lacus luctus accumsan tortor posuere ac. Sapien pellentesque habitant morbi tristique senectus et. Vivamus arcu felis bibendum ut tristique. Sed faucibus turpis in eu mi bibendum neque. Vestibulum morbi blandit cursus risus at. Gravida cum sociis natoque penatibus et magnis dis parturient. Mauris pharetra et ultrices neque ornare. Augue interdum velit euismod in pellentesque massa. Purus ut faucibus pulvinar elementum. Nunc sed velit dignissim sodales ut eu sem. Lacus viverra vitae congue eu consequat ac felis donec et.</p>
                <p style="text-align:justify">Diam sollicitudin tempor id eu nisl nunc. Integer feugiat scelerisque varius morbi enim nunc faucibus. Sit amet nisl suscipit adipiscing bibendum. Nullam non nisi est sit amet. Ullamcorper sit amet risus nullam. Amet tellus cras adipiscing enim eu. Quam pellentesque nec nam aliquam sem et tortor consequat. Pulvinar elementum integer enim neque volutpat ac. Dignissim convallis aenean et tortor at risus viverra. Aliquet bibendum enim facilisis gravida. Vitae et leo duis ut diam quam nulla porttitor massa. Mauris augue neque gravida in fermentum et sollicitudin. Ut etiam sit amet nisl. Auctor elit sed vulputate mi. Gravida rutrum quisque non tellus orci ac. Nunc pulvinar sapien et ligula.</p>
                <p style="text-align:justify">Sapien nec sagittis aliquam malesuada bibendum arcu vitae elementum. Scelerisque purus semper eget duis at. Consequat semper viverra nam libero justo laoreet. Vulputate dignissim suspendisse in est ante. Gravida cum sociis natoque penatibus et magnis. Id donec ultrices tincidunt arcu non. Massa massa ultricies mi quis hendrerit dolor magna eget est. Pharetra massa massa ultricies mi quis hendrerit dolor. Habitant morbi tristique senectus et netus et malesuada. Sed sed risus pretium quam vulputate.</p>
            </div>
        </div>
    </main>
    <footer class='container'>
        <p>&copy; LDBT Project Management System 2020-2021</p>
    </footer>`;
    $("#page-content").html(home_page_html);
    // chage page title
    changePageTitle("LDBT Project");
}