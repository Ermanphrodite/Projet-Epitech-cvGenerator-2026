<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <style>
            .cv-table {
                width: 100%;
                border-collapse: collapse;
                font-family: Helvetica, sans-serif;
            }

            .header-left {
                width: 60%;
                padding-bottom: 10px;
            }

            .header-name {
                margin-top: 0px;
                margin-bottom: 0px;
                margin-right: 0px;
                margin-left: 0px;
                font-size: 24px;
                text-transform: uppercase;
            }

            .header-title {
                margin-top: 5px;
                margin-bottom: 0px;
                margin-right: 0px;
                margin-left: 0px;
                font-size: 18px;
                color: #555555;
            }

            .header-right {
                width: 40%;
                text-align: right;
                vertical-align: bottom;
                padding-bottom: 10px;
                font-size: 14px;
            }

            .contact-item {
                margin-bottom: 5px;
            }

            .desc-cell {
                padding-top: 20px;
                padding-bottom: 20px;
            }

            .desc-text {
                margin-top: 0px;
                margin-bottom: 0px;
                margin-right: 0px;
                margin-left: 0px;
                line-height: 1.5;
                text-align: justify;
                color: #333333;
            }

            .section-header-cell {
                padding-top: 10px;
            }

            .section-title {
                border-bottom-width: 2px;
                border-bottom-style: solid;
                border-bottom-color: #333333;
                padding-bottom: 5px;
                margin-bottom: 15px;
                text-transform: uppercase;
                font-size: 16px;
                margin-top: 0px;
            }

            .item-header-left {
                vertical-align: top;
            }

            .item-title {
                font-size: 16px;
                font-weight: bold;
            }

            .item-subtitle {
                color: #555555;
                font-style: italic;
                margin-top: 4px;
            }

            .item-subtitle-plain {
                color: #555555;
                margin-top: 4px;
            }

            .item-header-right {
                text-align: right;
                vertical-align: top;
                color: #777777;
                font-size: 14px;
            }

            .item-body-cell {
                padding-bottom: 20px;
            }

            .item-description {
                line-height: 1.5;
                color: #444444;
            }

            .formation-cell {
                vertical-align: top;
                padding-bottom: 5px;
            }

            .skills-table {
                width: 100%;
                border-collapse: collapse;
            }

            .skill-row {
                border-bottom-width: 1px;
                border-bottom-style: solid;
                border-bottom-color: #eeeeee;
            }

            .skill-name {
                padding-top: 8px;
                padding-bottom: 8px;
                font-weight: bold;
                width: 30%;
            }

            .skill-level {
                padding-top: 8px;
                padding-bottom: 8px;
                color: #555555;
            }
        </style>
    </head>
    <body>
        <div class="cv-container cv-card shadow">
            <div class="cv-body">
                <table class="cv-table">
                    <tr>
                        <td class="header-left">
                            <h1 class="header-name">
                                <span id="view-lastname"><?php echo $lastName?></span> 
                                <span id="view-firstname"><?php echo $firstName?></span>
                            </h1>
                            <h2 class="header-title">
                                <span id="view-headline"><?php echo $generalTitle?></span>
                            </h2>
                        </td>
                        <td class="header-right">
                            <div class="contact-item">
                                <span id="view-email"><?php echo $email?></span>
                            </div>
                            <div>
                                <span id="view-phone"><?php echo $phone?></span>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2" class="desc-cell">
                            <p class="desc-text">
                                <span id="view-desc"><?php echo $desc?></span>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2" class="section-header-cell">
                            <h3 class="section-title">Expérience Professionnelle</h3>
                        </td>
                    </tr>

                <?php if ($countExp > 0) {?>
                    <tbody id="preview-experiences-list">
                        <?php for($i = 0; $i < $countExp; $i++) {?>
                        <tr>
                            <td class="item-header-left">
                                <span class="item-title"><?php echo htmlspecialchars($experiences['title'][$i] ?? "")?></span>
                                <div class="item-subtitle">
                                    <span><?php echo htmlspecialchars($experiences['businessName'][$i] ?? "")?></span>
                                </div>
                            </td>
                            <td class="item-header-right">
                                <span><?php echo htmlspecialchars($experiences['startDate'][$i] ?? "")?></span> – <span><?php echo htmlspecialchars($experiences['endDate'][$i] ?? "")?></span>
                            </td>
                        </tr>
                        <tr class="skill-row">
                            <td colspan="2" class="item-body-cell">
                                <div class="item-description">
                                    <span><?php echo htmlspecialchars($experiences['missionDesc'][$i] ?? "")?></span>
                                </div>
                            </td>
                        </tr>
                        <?php }?>
                    </tbody>
                <?php }?>
                
                    <tr>
                        <td colspan="2" class="section-header-cell">
                            <h3 class="section-title">Formation</h3>
                        </td>
                    </tr>

                    <?php if ($formaCount > 0) {?>
                    <tbody id="preview-formations-list">
                        <?php for($i = 0; $i < $formaCount; $i++) {?>
                        <tr>
                            <td class="formation-cell">
                                <span class="item-title"><?php echo htmlspecialchars($formations['formation'][$i]) ?? "";?></span>
                                <div class="item-subtitle-plain">
                                    <span><?php echo htmlspecialchars($formations['formationPlace'][$i]) ?? "";?></span>
                                </div>
                            </td>
                            <td class="item-header-right">
                                <span><?php echo htmlspecialchars($formations['formationStartDate'][$i]) ?? "";?></span> – <span><?php echo htmlspecialchars($formations['formationEndDate'][$i]) ?? "";?></span>
                            </td>
                        </tr>
                        <tr class="skill-row">
                            <td colspan="2" class="item-body-cell">
                                <div class="item-description">
                                    <span><?php echo htmlspecialchars($formations['formationDesc'][$i]) ?? "";?></span>
                                </div>
                            </td>
                        </tr>
                        <?php }?>
                    </tbody>
                    <?php }?>

                    <tr>
                        <td colspan="2" class="section-header-cell">
                            <h3 class="section-title">Compétences</h3>
                        </td>
                    </tr>
                    <?php if ($skillsCount > 0) {?>
                    <tbody id="preview-skill-list">
                        <?php for($i = 0; $i < $skillsCount; $i++) {?>
                        <tr>
                            <td colspan="2">
                                <table class="skills-table">
                                    <tr class="skill-row">
                                        <td class="skill-name">
                                            <span><?php echo htmlspecialchars($skills['skill'][$i] ?? [])?></span>
                                        </td>
                                        <td class="skill-level">
                                            <span><?php echo htmlspecialchars($skills['skillLevel'][$i] ?? [])?></span>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <?php }?>
                    </tbody>
                    <?php }?>
                </table>
            </div>
        </div>
    </body>
</html>