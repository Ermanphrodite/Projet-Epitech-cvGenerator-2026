const expParent = document.getElementById('experiences-wrapper')
const expButton = document.getElementById('expButton')
const expBlockImport = document.querySelector('.experience-item')
const tabExp = document.getElementById('preview-experiences-list')
const delExperienceBtn = document.getElementById('expButtonDel')

const formaParent = document.getElementById('formations-wrapper')
const formaButton = document.getElementById('formaButton')
const formaBlockImport = document.querySelector('.formations-item')
const tabForma = document.getElementById('preview-formations-list')
const delFormationBtn = document.getElementById('formaButtonDel')

const skillParent = document.getElementById('skill-wrapper')
const skillButton = document.getElementById('skillButton')
const skillBlockImport = document.querySelector('.skill-item')
const tabSkill = document.getElementById('preview-skill-list')
const delSkillBtn = document.getElementById('skillsButtonDel')

expButton.addEventListener("click", (e) => {
    e.preventDefault();
    /* déclenche l'evenement par defaut du boutton */
    const expBlock = expBlockImport.cloneNode(true);
    /* prédéfinit le clone de l'élement qui possède la class .experience-tiem */
    const expInputCleaner = expBlock.querySelectorAll("input");
    /* selectionne toutes les inputs du clone expBlock*/
    expInputCleaner.forEach(input => {
        /* pour chacune des entrées*/
        input.value = "";    
        /* définit les inputs vides pour les nettoyer*/
    });
    expParent.prepend(expBlock)
    /*Fais apparaitre le clone expBlock au dessus de expParent*/
    updateExperiencePreview()
    /* initie la function updateExperencePreview */
});

formaButton.addEventListener("click", (e) => {
    e.preventDefault();
    const formaBlock = formaBlockImport.cloneNode(true);
    const formaInputCleaner = formaBlock.querySelectorAll("input");
    formaInputCleaner.forEach(input => {
        input.value = "";
    });
    formaParent.prepend(formaBlock);
    updateFormationsPreview();
})

skillButton.addEventListener("click", (e) => {
    e.preventDefault();
    const skillBlock = skillBlockImport.cloneNode(true);
    const skillInputCleaner = skillBlock.querySelectorAll("input");
    skillInputCleaner.forEach(input => {
        input.value = "";
    });
    skillParent.prepend(skillBlock);
    updateSkillPreview();
})


delExperienceBtn.addEventListener("click", (e) => {
    e.preventDefault();
    const child = document.querySelector('.experience-item')
    child.remove()
    updateExperiencePreview();
})

delFormationBtn.addEventListener("click", (e) => {
    e.preventDefault();
    const child = document.querySelector('.formations-item')
    child.remove()
    updateFormationsPreview();
})

delSkillBtn.addEventListener("click", (e) => {
    e.preventDefault();
    const child = document.querySelector('.skill-item')
    child.remove()
    updateSkillPreview();
})


function updateExperiencePreview() {
    let expDrive = "";
    /* initie expDrive sur vide */
    const expGrabber = document.querySelectorAll('.experience-item')
    /* récupère toutes les inputs qui possèdent la classe .experience-item*/
    expGrabber.forEach(element => {
        /* pour chacune des inputs stockées dans expGrabber*/
        const expTitle = element.querySelector('.input-postTitle').value;
        /* récupère les valeur des elements qui possèdent la classe .input-postTitle*/
        const expEntreprise = element.querySelector('.input-businessName').value;
        const expStartDate = element.querySelector('.input-startDate').value;
        const expEndDate = element.querySelector('.input-endDate').value;
        const expMissionDesc = element.querySelector('.input-missionDesc').value;

        expDrive += `
        <tbody id="preview-experiences-list">
            <tr>
                <td class="item-header-left">
                    <span class="item-title">${expTitle}</span>
                    <div class="item-subtitle">
                        <span>${expEntreprise}</span>
                    </div>
                </td>
                <td class="item-header-right">
                    <span>${expStartDate}</span> – <span>${expEndDate}</span>
                </td>
            </tr>
            <tr class="skill-row">
                <td colspan="2" class="item-body-cell">
                    <div class="item-description">
                        <span>${expMissionDesc}</span>
                    </div>
                </td>
            </tr>
        </tbody>`;
        /*incrémente de un ce qu'il y a entre les backticks*/


    })
    tabExp.innerHTML = expDrive;
    /*ça remplace tabExp par expDrive*/
}

function updateFormationsPreview() {
    let formaDrive = "";
    const formaGrabber = document.querySelectorAll('.formations-item')
    formaGrabber.forEach(element => {
        const formaTitle = element.querySelector('.input-formation').value;
        const formaPlace = element.querySelector('.input-formationPlace').value;
        const formaStartDate = element.querySelector('.input-formationStartDate').value;
        const formaEndDate = element.querySelector('.input-formationEndDate').value;
        const formaMissionDesc = element.querySelector('.input-formationDesc').value;

        formaDrive += `
        <tbody id="preview-formations-list">
            <tr>
                <td class="formation-cell">
                    <span class="item-title">${formaTitle}</span>
                    <div class="item-subtitle-plain">
                        <span>${formaPlace}</span>
                    </div>
                </td>
                <td class="item-header-right">
                    <span>${formaStartDate}</span> – <span>${formaEndDate}</span>
                </td>
            </tr>
            <tr class="skill-row">
                <td colspan="2" class="item-body-cell">
                    <div class="item-description">
                        <span>${formaMissionDesc}</span>
                    </div>
                </td>
            </tr>
        </tbody>`;
    })
    tabForma.innerHTML = formaDrive;
}


function updateSkillPreview() {
        let skillDrive = "";
    const skillGrabber = document.querySelectorAll('.skill-item')
    skillGrabber.forEach(element => {
        const skillTitle = element.querySelector('.input-skill').value;
        const skillPlace = element.querySelector('.input-skillLevel').value;

        skillDrive += `
        <tbody id="preview-skill-list">
            <tr>
                <td colspan="2">
                    <table class="skills-table">
                        <tr class="skill-row">
                            <td class="skill-name">
                                <span id="view-skill">${skillTitle}</span>
                            </td>
                            <td class="skill-level">
                                <span id="view-skillLevel">${skillPlace}</span>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </tbody>`;
    })
    tabSkill.innerHTML = skillDrive;
}




function inputPreview(idInput, idPreview, defaut) {
    const formInput = document.getElementById(idInput)
    const formPreview = document.getElementById(idPreview)

    if (formInput && formPreview) {
        formInput.addEventListener('input', (e) => {
            formPreview.innerText = e.target.value || defaut
        });
    };
};



inputPreview("input-lastname", "view-lastname", 'Nom')
inputPreview('input-firstname', 'view-firstname', 'Prénom')
inputPreview('input-headline', 'view-headline', 'Titre du poste')
inputPreview('input-email', 'view-email', 'email@exemple.com')
inputPreview('input-phone', 'view-phone', '06 12 34 56 78')
inputPreview('input-desc', 'view-desc', 'Description personnelle...')

expParent.addEventListener('input', updateExperiencePreview);
formaParent.addEventListener('input', updateFormationsPreview);
skillParent.addEventListener('input', updateSkillPreview);
