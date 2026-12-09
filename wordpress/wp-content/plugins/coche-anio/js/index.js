var can_vote_cache = {};
var login_url = WPSalsaChiles.login_url;
var urlAPIconcursos = WPSalsaChiles.api_url;
var wp_url = WPSalsaChiles.wp_url;
var participantProvider;
var idSuscriptor = false;
var voter;
var storager;
var stored_votes = [];
/**
 * Text literals
 */
var messages = {
  error_vote:
    "Ha ocurrido un problema durante la votación y el voto no se ha podido registrar",
  vote: "VOTAR",
  logIn: "VOTAR",
  success_vote: "¡VOTADO!",
};

async function render_vote_buttons(userid) {
  const contests_ids = get_contests_id();

  if (storager) {
    stored_votes = (await storager.get()).votes;

    let alreadyVotedThisContest = contests_ids.find((contestId) =>
      stored_votes.find((sv) => sv.contestId == contestId)
    );

    if (alreadyVotedThisContest) {
      hide_all_vote_buttons();
      return;
    }
  }

  if (!(await user_logged_in())) {
    update_ui_buttons_no_session();
    return;
  }
  // await load_vote_status(contests_ids);
  update_ui_vote_buttons(contests_ids, userid);
  update_events_vote_buttons(contests_ids);
}

/**
 * Gets contests ids buttons rendered in page
 * @returns
 */
function get_contests_id() {
  return [
    ...new Set(
      [].slice
        .call(document.getElementsByClassName("vote-button"))
        .map((button) => button.dataset.contest)
    ),
  ];
}

function existsCallBackVote() {
  let callbackVote = getVotePendingCookie();
  return callbackVote && callbackVote.contestId && callbackVote.candidateId;
}

async function voteIfCallbackFromGigya() {
  let callbackVote = getVotePendingCookie();
  if (callbackVote && callbackVote.contestId && callbackVote.candidateId) {
    let button = jQuery(
      '.vote-button[data-candidate="' + callbackVote.candidateId + '"]'
    );

    if (button) {
      await vote(
        callbackVote.contestId,
        callbackVote.candidateId,
        button.get(0)
      );
    }
  }

  removeCallbackCookie();
}

function composeCookieCallback(button) {
  setCallbackVoteCookie(button.dataset.contest, button.dataset.candidate);
}

function getVotePendingCookie() {
  var voteCookie = document.cookie.split(";").find((cookie) => {
    return cookie.includes("vcsc_callback_vote=");
  });

  if (voteCookie) {
    return JSON.parse(voteCookie.replace("vcsc_callback_vote=", ""));
  }
  return false;
}

function setCallbackVoteCookie(contestId, candidateId) {
  let callbackCookie = { contestId: contestId, candidateId: candidateId };
  document.cookie =
    "vcsc_callback_vote=" + JSON.stringify(callbackCookie) + ";path=/";
}

function removeCallbackCookie() {
  document.cookie = "vcsc_callback_vote=" + JSON.stringify("{}") + ";path=/";
}

/**
 * Check if the contest can be voted
 * @param {*} contests_ids
 */
async function user_logged_in() {
  if (participantProvider.participant.id == '') {
    return false;
  }
  return true;
}

/**
 * Check if the contest can be voted
 * @param {*} contests_ids
 */
async function load_vote_status(contests_ids) {
  var voteChecker = new VOCPG.GeCVoteChecker(participantProvider.participant);
  for (const contest_id of contests_ids) {
    can_vote_cache[`${contest_id}`] = await voteChecker.canVote( );
  }
}

/**
 * Updates UI button for login
 */
function update_ui_buttons_no_session() {
  document.querySelectorAll(`.vote-button`).forEach((button) => {
    disable_ui_vote_button(button, new VOCPG.VoteResult(false, messages.logIn));
    add_login_click_handler(button);
  });
}

/**
 * Hides all vote buttons
 */
function hide_all_vote_buttons() {
  document.querySelectorAll(`.vote-button`).forEach((button) => {
    button.remove();
  });
}

/**
 * Hide button from vote
 */
 function hide_vote_button(button) {
   const button_text = button.querySelector(".vote-button-text");
   button.disabled = true;
   button.classList.remove("loading");
   button_text.innerHTML = messages.success_vote;
 }

/**
 * Updates the button´s UI with can vote results
 * @param {*} contests_ids
 */
function update_ui_vote_buttons(contests_ids, userid) {
  document.querySelectorAll(`.vote-button`).forEach((button) => {
    const contest = button.dataset.contest;
    const candidate = button.dataset.candidate;

    var datosVotacion = {
        action: 'comprobar_votacion_existente',
        contest: contest,
        candidate: candidate,
        userid: userid
    };

    jQuery.post(VotacionVars.ajax_url, datosVotacion, function (response) {
        if (response.success) {
          response.data.existe
            ? enable_ui_vote_button(button)
            : hide_vote_button(button);
        }
    }).fail(function(xhr) {
      console.error(xhr.responseJSON ? xhr.responseJSON.data.message : 'Error en la petición.');
    });

  });
}

// function update_ui_vote_buttons(contests_ids) {
//   contests_ids.forEach((contest_key) => {
//     document
//       .querySelectorAll(`[data-contest="${contest_key}"]`)
//       .forEach((button) => {
//         can_vote_cache[contest_key]
//           console.log('5555555555555555', can_vote_cache[contest_key])
//           ? enable_ui_vote_button(button)
//           : hide_all_vote_buttons();
//         return false;
//         /*disable_ui_vote_button_already_voted(
//               button,
//               can_vote_cache[contest_key]
//             );*/
//       });
//   });
// }

/**
 * Updates the button´s UI with can vote results
 * @param {*} contests_ids
 */
function update_events_vote_buttons(contests_ids) {
  contests_ids.forEach((contest_key) => {
    document.querySelectorAll(`[data-contest="${contest_key}"]`).forEach((button) => {
        can_vote_cache[contest_key]
          ? add_vote_click_handler(button)
          : false;
      });
  });
}

/**
 * Enables the vote button
 * @param {*} button
 */
function enable_ui_vote_button(button) {
  if (button.classList.contains("voting-now")) {
    return;
  }

  const button_text = button.querySelector(".vote-button-text");
  button.disabled = false;
  button.classList.remove("loading");
  button_text.innerHTML = messages.vote;
}

/**
 * Set same buttons loading status
 * @param {*} loading
 * @param {*} button
 */
function hide_buttons_with_loading(button) {
  const button_text = button.querySelector(".vote-button-text");
  button_text.innerHTML = "";
  button.classList.add("loading");
  hide_same_contests_buttons(button);
}

/**
 * Set same buttons loading status
 * @param {*} loading
 * @param {*} button
 */
function show_buttons_with_loading(button) {
  const button_text = button.querySelector(".vote-button-text");
  button_text.innerHTML = messages.vote;
  button.classList.remove("loading");
  show_same_contests_buttons(button);
}

/**
 * Disables the vote button
 * @param {*} button
 */
function disable_ui_vote_button(button, can_vote_result) {
  const button_text = button.querySelector(".vote-button-text");
  button.disabled = true;
  button.classList.remove("loading");
  button_text.innerHTML = can_vote_result.message;
}

/**
 * Hides all buttons except the voted element
 * @param {*} button
 */
function disable_ui_vote_button_already_voted(button, can_vote_result) {
  const button_text = button.querySelector(".vote-button-text");
  button.disabled = true;
  button.classList.remove("loading");
  button.classList.add("disabled");

  if (exists_previous_votes()) {
    if (contest_already_voted(button.dataset.contest)) {
      //Hides buttons if voted on this category
      hide_all_vote_buttons();
      return;

      /*if (candidate_already_voted(button.dataset.candidate)) {
        button_text.innerHTML = messages.success_vote;
        displayAlreadyVoted();
        return;
      }
      button.remove();*/
    } else {
      button_text.innerHTML = can_vote_result.message;
    }
  } else {
    button_text.innerHTML = can_vote_result.message;
  }
}

/**
 * Check if candidate has been voted previosly
 * @param {*} candidate
 * @returns
 */
function candidate_already_voted(candidate) {
  return stored_votes.find((voted) => voted.candidateId == candidate);
}

/**
 * Check if contest has been voted previosly
 * @param {*} candidate
 * @returns
 */
function contest_already_voted(contest) {
  return stored_votes.find((voted) => voted.contestId == contest);
}

/**
 * Check if exists previous stored votes
 * @returns
 */
function exists_previous_votes() {
  return stored_votes.length > 0;
}

/**
 * Adds vote behaviour to button
 * @param {*} button
 */
function add_vote_click_handler(button) {
  button.addEventListener("click", function () {
    vote(button.dataset.contest, button.dataset.candidate, button);
  });
}

/**
 * Adds vote behaviour to button
 * @param {*} button
 */
function add_login_click_handler(button) {
  //Clear listeners
  //button.replaceWith(button.cloneNode(true));
  button.addEventListener("click", function (e) {
    composeCookieCallback(button);
    displayMessageLoggin('Para poder votar tienes que iniciar sesión');
  });
}

/**
 * Vote for a participant
 * @param {*} contest
 * @param {*} participant
 */
async function vote(contest, participant, button) {
  button.classList.add("voting-now");
  hide_buttons_with_loading(button);
  // handle_vote_result(await voter.vote(contest, participant), button);
  votarCocheData(participantProvider, idSuscriptor, contest, participant, button);
}

/**
 * Handles the vote result
 * @param {*} result
 */
function handle_vote_result(result, button) {
  button.classList.remove("voting-now");
  if (result.result) {
    update_vote_complete(result, button);
  } else {
    // show_buttons_with_loading(button);
    // displayMessage(result.message);
    alert(messages.error_vote);
  }
}

/**
 * Updates the button element on vote completed
 * @param {*} button
 */
function update_vote_complete(result, button) {
  const button_text = button.querySelector(".vote-button-text");
  button.disabled = false;
  button.classList.remove("loading");
  button_text.innerHTML = messages.success_vote;
  button.replaceWith(button.cloneNode(true));
  hide_same_contests_buttons(button);
  displaySuccessVote();
}

/**
 * Hides buttons for same contest
 */
function hide_same_contests_buttons(button) {
  document
    .querySelectorAll(`[data-contest="${button.dataset.contest}"]`)
    .forEach((btn) => {
      if (button.dataset.candidate != btn.dataset.candidate) {
        btn.classList.add("voted-disabled");
      }
    });
}

/**
 * Hides buttons for same contest
 */
function show_same_contests_buttons(button) {
  document
    .querySelectorAll(`[data-contest="${button.dataset.contest}"]`)
    .forEach((btn) => {
      if (button.dataset.candidate != btn.dataset.candidate) {
        btn.classList.remove("voted-disabled");
      }
    });
}

function displaySuccessVote() {
  displayModal({
    title: "¡Gracias por votar!",
    text: "Tu voto se ha registrado correctamente",
    button: "SEGUIR NAVEGANDO",
    action: function () {
      document.location.reload();
    },
  });
}

function displayErrorVote() {
  displayModal({
    title: "Ha ocurrido un error...",
    text: "Tu voto no ha podido ser registrado correctamente.\nPor favor, inténtalo de nuevo",
    button: "RECARGAR PÁGINA",
    action: function () {
      document.location.reload();
    },
  });
}

function displayMessage(message) {
  displayModal({
    title: "¡Atención!",
    text: message,
    button: "SEGUIR NAVEGANDO",
    action: function () {
      document.location.reload();
    },
  });
}

function displayMessageLoggin(message) {
  document.location.href = login_url;
  // displayModal({
  //   title: "¡Atención!",
  //   text: message,
  //   button: "INICIAR SESIÓN",
  //   action: function () {
  //     console.log('hacer login');
  //     // setTimeout(function () {
  //       document.location.href = login_url;
  //     // }, 200);
  //   },
  // });
}

function displayAlreadyVoted() {
  displayModal({
    title: "¡Ya habías votado!",
    text: "¡Ya habías votado!",
    button: "SEGUIR NAVEGANDO",
    action: function () {
      document.location.reload();
    },
  });
}

function displayModal({ title, text, button, action }) {
  if (jQuery("#vcsc-modal").is(":visible")) {
    return false;
  }

  jQuery("#message_popup_title").html(title);
  jQuery("#message_popup_text").html(text);
  jQuery("#message_popup_button").html(button);
  jQuery("#message_popup_button").html(button);

  //Handle strategy
  jQuery("#message_popup_button").off("click");
  jQuery("#message_popup_button").click(function () {
    action();
    jQuery("#vcsc-modal").hide();
  });

  //Close button
  jQuery("#vcsc-modal-close").off("click");
  jQuery("#vcsc-modal-close").click(function () {
    jQuery("#vcsc-modal").hide();
  });

  jQuery("#vcsc-modal").show();
}

// jQuery(document).ready(function () {
//   console.log("DOCUMENT READY");

//   if (typeof Voonto != "undefined") {
//     console.log("WAIT FOR VOONTO READY");

//     Voonto.ready.then(function (app) {
//       console.log("VOONTO READY. WAIT FOR vocuser:userdata");

//       app.when("vocuser:userdata").then(async function (userData) {
//         console.log("vocuser:userdata RECEIVED");

//         var userInfo = userData.responseGetUserInfo;
//         var user = userInfo.user;
//         participantProvider = new VOCPG.GeCParticipantDataProvider(user);
//         currentParticipant = await participantProvider.getCurrentParticipant();
//         if (currentParticipant) {
//           storager = new VOCPG.CookieVoteStorager(currentParticipant.id);
//           voter = new VOCPG.SalsaChilesVoter(
//             participantProvider,
//             new VOCPG.GeCVoteChecker(participantProvider),
//             storager
//           );

//           voteIfCallbackFromGigya();
//         }

//         render_vote_buttons();
//       });
//     });
//   } else {
//     hide_all_vote_buttons();
//   }
// });


jQuery(document).ready(function () {
  console.log("DOCUMENT READY");

  if (typeof Voonto != "undefined") {
    console.log("WAIT FOR VOONTO READY");

    Voonto.ready.then(function (app) {
      console.log("VOONTO READY. WAIT FOR vocuser:userdata");

      Promise.all([
          app.when('vocuser:ready'),
          app.when('vocuser:getusertype'),
          app.when('vocuser:userdata')
        ]).then(function ([gigyaUX, userTypeResponse, userdata]) {
          console.debug('[mejorcoche-script] votarCoche vocuser:ready');

          const userType = userTypeResponse.responseGetUserType;
          var userInfo = userdata.responseGetUserInfo;
          var user = userInfo.user;


          if (userType === 'anonimo') {
            // gigyaUX.updateCustomerServiceInCookieVocUser(serviceId, serviceReference);
            // gigyaUX.showLogin();
            update_ui_buttons_no_session();
            return false;
          }

          app.when('rtim:ev-auth-ready')
            .then(response => {

              const segments = response.segments || [];
              const isSuscriptor = segments.includes('UserType-CocheDelAno');

              const contests_ids = get_contests_id();
              for (const contest_id of contests_ids) {
                can_vote_cache[`${contest_id}`] = true;
              }

              if (isSuscriptor) {
                // urlThanks = urlThanksPremium;
                idSuscriptor = true;
              }
              participantProvider = new VOCPG.GeCParticipantDataProvider(user);
              if (participantProvider) {
                // votarCocheData(userdata, isSuscriptor);
                storager = new VOCPG.CookieVoteStorager(participantProvider.participant.id);
                voter = new VOCPG.SalsaChilesVoter(
                  participantProvider,
                  new VOCPG.GeCVoteChecker(participantProvider),
                  storager
                );
                // voteIfCallbackFromGigya();

              }
              console.log('FUNCION RENDER BOTONES')
              render_vote_buttons(user.UID);

            }).catch(error => {
              console.error(`[mejorcoche-script] peticion Ekos: ${userType} ${error}`);
              return false;
            });
        });
    });
  } else {
    hide_all_vote_buttons();
  }
});



function votarCocheData (userData, isSuscriptor = false, concursoID, candidatoID, button) {

  button.classList.remove("voting-now");


  const user = userData.participant.extra.gigyaData;
  const providerId = user?.identities?.facebook?.providerUID || '';

  const arrData = {
    name: user.firstName + ' ' + user.lastName,
    nickname: user.nickname,
    email: user.email,
    UID: user.UID,
    facebook: providerId
  };


  jQuery(document).ready(function($) {
      var datosVotacion = {
          action: 'registrar_votacion',
          nonce: VotacionVars.nonce, // Enviamos el nonce generado
          uuid: user.UID,
          contest: concursoID,
          candidate: candidatoID
      };

    $.post(VotacionVars.ajax_url, datosVotacion, function (response) {
          if (response.success) {
            // console.log(response.data.message);
            $.post(urlAPIconcursos + "contest/login", JSON.stringify(arrData), function (loginData) {
                const dataUserId = loginData.user.id;
                //const wpIP = jQuery('#wpIP').val();//ip del usuario
                let arr_vote = {
                  contest: concursoID,
                  catid: candidatoID,
                  user: dataUserId,
                  token: user.UID,
                  subjetive: 0,
                  ip: '192.168.99.1'
                };

                if (isSuscriptor) {
                  arr_vote.suscriber = '1';
                }

                  $.post(urlAPIconcursos+"contest/vote-subscriptor",JSON.stringify(arr_vote),function(voteData) {
                    console.log('[mejorcoche-script] votarCocheData contest/vote-subscriptor result', voteData);

                    if (200 === voteData?.code && voteData?.voteId) {
                      update_vote_complete(voteData, button);
                    } else {
                      show_buttons_with_loading(button);
                      displayMessage(voteData.message);
                      // alert(messages.error_vote);
                    }
                  },'json');

            });
          }
      }).fail(function(xhr) {
        console.error(xhr.responseJSON ? xhr.responseJSON.data.message : 'Error en la petición.');
        // displayMessage(xhr.responseJSON.data.message);
        displayAlreadyVoted();
      });
  });



  // jQuery.post(urlAPIconcursos + "contest/login", JSON.stringify(arrData), function (loginData) {
  //     const dataUserId = loginData.user.id;
  //     //const wpIP = jQuery('#wpIP').val();//ip del usuario
  //     let arr_vote = {
  //       contest: concursoID,
  //       catid: candidatoID,
  //       user: dataUserId,
  //       token: user.UID,
  //       subjetive: 0,
  //       ip: '192.168.99.1'
  //     };

  //     if (isSuscriptor) {
  //       arr_vote.suscriber = '1';
  //     }

  //       jQuery.post(urlAPIconcursos+"contest/vote-subscriptor",JSON.stringify(arr_vote),function(voteData) {
  //         console.log('[mejorcoche-script] votarCocheData contest/vote-subscriptor result', voteData);

  //         if (200 === voteData?.code && voteData?.voteId) {
  //           update_vote_complete(result, button);
  //     //       $('<form method="POST" action="'+ urlThanks +'">' +
  //     //         '<input id="userId" name="userId" type="hidden" value="'+dataUserId+'" />' +
  //     //         '<input id="voteId" name="voteId" type="hidden" value="'+voteData.voteId+'" />' +
  //     //         '<input id="catId" name="catId" type="hidden" value="'+candidatoID+'" />' +
  //     //         '<input id="cId" name="cId" type="hidden" value="'+concursoID+'" />' +
  //     //         '</form>').appendTo('body').submit();
  //         } else {
  //           show_buttons_with_loading(button);
  //           displayMessage(voteData.message);
  //           // alert(messages.error_vote);
  //         }
  //       },'json');

  // });

  // $.post(urlAPIconcursos+"contest/login", JSON.stringify(arrData), function(loginData) {
  //   Logger.debug('[mejorcoche-script] votarCocheData contest/login result', loginData);

  //   const dataUserId = loginData.user.id;
  //   //const wpIP = jQuery('#wpIP').val();//ip del usuario
  //   let arr_vote = {
  //     contest: concursoID,
  //     catid: candidatoID,
  //     user: dataUserId,
  //     token: user.UID,
  //     subjetive: 0,
  //     ip: '192.168.99.1'
  //   };

  //   if (isSuscriptor) {
  //     arr_vote.suscriber = '1';
  //   }

  //   Logger.debug('[mejorcoche-script] votarCocheData contest/vote-subscriptor', arr_vote);

  //   $.post(urlAPIconcursos+"contest/vote-subscriptor",JSON.stringify(arr_vote),function(voteData) {
  //     Logger.debug('[mejorcoche-script] votarCocheData contest/vote-subscriptor result', voteData);

  //     if (200 === voteData?.code && voteData?.voteId) {
  //       $('<form method="POST" action="'+ urlThanks +'">' +
  //         '<input id="userId" name="userId" type="hidden" value="'+dataUserId+'" />' +
  //         '<input id="voteId" name="voteId" type="hidden" value="'+voteData.voteId+'" />' +
  //         '<input id="catId" name="catId" type="hidden" value="'+candidatoID+'" />' +
  //         '<input id="cId" name="cId" type="hidden" value="'+concursoID+'" />' +
  //         '</form>').appendTo('body').submit();
  //     }
  //   },'json');
  // },'json');
}
